"use server";

import { revalidatePath, updateTag } from "next/cache";
import { redirect } from "next/navigation";
import { z } from "zod";
import { baliToday, CANCELLABLE, newBookingCode, nightsBetween, normalizeBookingCode } from "@/lib/booking";
import { canOpenBooking, grantBookingAccess } from "@/lib/booking-access";
import { getBooking } from "@/lib/bookings-data";
import { fieldErrors, formValues, type FormState } from "@/lib/form";
import { TOO_MANY, withinRateLimit } from "@/lib/rate-limit";
import { createAdminClient } from "@/lib/supabase/admin";

// Port dari BookingController dan ReviewController di Laravel. Pesan validasi sama dengan versi Laravel.

const isRealDate = (value: string) => /^\d{4}-\d{2}-\d{2}$/.test(value) && new Date(`${value}T00:00:00Z`).toISOString().slice(0, 10) === value;
const email = (max: number) =>
  z.string().trim().min(1, "Email harus diisi").max(max, `Email maksimal ${max} karakter`).pipe(z.email("Format email tidak valid"));

// ---------- Pesan villa ----------

const BOOKING_FIELDS = ["villa_id", "name", "email", "check_in_date", "check_out_date", "number_of_guests", "special_requests"];
const bookingSchema = z.object({
  villa_id: z.string().regex(/^\d+$/, "Villa harus dipilih"),
  name: z.string().trim().min(1, "Nama lengkap harus diisi").max(100, "Nama maksimal 100 karakter"),
  email: email(150),
  check_in_date: z.string().min(1, "Tanggal check-in harus diisi").refine(isRealDate, "Tanggal check-in tidak valid"),
  check_out_date: z.string().min(1, "Tanggal check-out harus diisi").refine(isRealDate, "Tanggal check-out tidak valid"),
  number_of_guests: z.string().min(1, "Jumlah tamu harus diisi").regex(/^\d+$/, "Jumlah tamu harus diisi").refine((value) => Number(value) >= 1, "Jumlah tamu minimal 1"),
  special_requests: z.string().trim().max(1000, "Permintaan khusus maksimal 1000 karakter"),
});

export async function createBooking(_previous: FormState, formData: FormData): Promise<FormState> {
  const values = formValues(formData, BOOKING_FIELDS);
  if (!(await withinRateLimit("booking", 10, 60))) return { values, message: TOO_MANY };

  const parsed = bookingSchema.safeParse(values);
  if (!parsed.success) return { values, errors: fieldErrors(parsed.error) };
  const data = parsed.data;

  // Tanggal dibandingkan dengan hari ini di Bali
  const errors: Record<string, string> = {};
  if (data.check_in_date < baliToday()) errors.check_in_date = "Tanggal check-in tidak boleh di masa lalu";
  if (data.check_out_date <= data.check_in_date) errors.check_out_date = "Tanggal check-out harus setelah check-in";
  if (Object.keys(errors).length) return { values, errors };

  // Nama, lokasi, harga, dan kapasitas selalu diambil dari database, bukan dari form
  const db = createAdminClient();
  const { data: villa, error: villaError } = await db
    .from("villas")
    .select("id, name, location, price_per_night, capacity")
    .eq("id", Number(data.villa_id))
    .eq("is_active", true)
    .maybeSingle();
  if (villaError) throw new Error(`Gagal membaca villa: ${villaError.message}`);
  if (!villa) return { values, message: "Villa ini sedang tidak tersedia" };

  const guests = Number(data.number_of_guests);
  if (guests > villa.capacity) return { values, errors: { number_of_guests: `Villa ini maksimal untuk ${villa.capacity} tamu` } };

  const nights = nightsBetween(data.check_in_date, data.check_out_date);
  const price = Number(villa.price_per_night);
  let code: string | null = null;
  // Kode unik dijaga database; bila kebetulan bentrok, coba kode lain
  for (let attempt = 0; attempt < 5 && !code; attempt++) {
    const candidate = newBookingCode();
    const { error } = await db.from("bookings").insert({
      code: candidate,
      villa_id: villa.id,
      villa_name: villa.name,
      villa_location: villa.location,
      price_per_night: price,
      name: data.name,
      email: data.email.toLowerCase(),
      check_in_date: data.check_in_date,
      check_out_date: data.check_out_date,
      number_of_guests: guests,
      number_of_nights: nights,
      total_price: price * nights,
      status: "pending",
      special_requests: data.special_requests || null,
    });
    if (!error) code = candidate;
    else if (error.code !== "23505") throw new Error(`Gagal menyimpan pesanan: ${error.message}`);
  }
  if (!code) throw new Error("Gagal membuat kode pesanan yang unik");

  await grantBookingAccess(code);
  redirect(`/pesanan/${code}?info=dibuat`);
}

// ---------- Cek Pesanan ----------

const lookupSchema = z.object({
  email: z.string().trim().min(1, "Email harus diisi").pipe(z.email("Format email tidak valid")),
  code: z.string().trim().min(1, "Kode pesanan harus diisi").max(20, "Kode pesanan terlalu panjang"),
});

export async function lookupBooking(_previous: FormState, formData: FormData): Promise<FormState> {
  const values = formValues(formData, ["email", "code"]);
  if (!(await withinRateLimit("cek-pesanan", 5, 60))) return { values, message: TOO_MANY };

  const parsed = lookupSchema.safeParse(values);
  if (!parsed.success) return { values, errors: fieldErrors(parsed.error) };

  // Kode unik, jadi cukup cari kodenya lalu cocokkan emailnya (tanpa membedakan huruf besar-kecil)
  const code = normalizeBookingCode(parsed.data.code);
  const { data: booking, error } = await createAdminClient().from("bookings").select("code, email").eq("code", code).maybeSingle();
  if (error) throw new Error(`Gagal membaca pesanan: ${error.message}`);
  if (!booking || booking.email.toLowerCase() !== parsed.data.email.toLowerCase()) {
    return { values, errors: { code: "Email atau kode pesanan tidak cocok." } };
  }

  await grantBookingAccess(booking.code);
  redirect(`/pesanan/${booking.code}`);
}

// ---------- Batalkan pesanan ----------

export async function cancelBooking(code: string): Promise<void> {
  if (!(await canOpenBooking(code))) redirect(`/cek-pesanan?kode=${encodeURIComponent(code)}&info=akses`);

  // Hanya pesanan yang masih menunggu atau dikonfirmasi; syaratnya ikut di query agar tidak ada balapan
  const { data, error } = await createAdminClient()
    .from("bookings")
    .update({ status: "cancelled" })
    .eq("code", code)
    .in("status", CANCELLABLE)
    .select("id");
  if (error) throw new Error(`Gagal membatalkan pesanan: ${error.message}`);
  redirect(`/pesanan/${code}?info=${data.length ? "dibatalkan" : "tidak-bisa-batal"}`);
}

// ---------- Ulasan ----------

const reviewSchema = z.object({
  rating: z
    .string()
    .min(1, "Rating harus dipilih")
    .refine((value) => !Number.isNaN(Number(value)), "Rating harus dipilih")
    .refine((value) => Number(value) >= 1, "Rating minimal 1 bintang")
    .refine((value) => Number(value) <= 5, "Rating maksimal 5 bintang"),
  comment: z.string().trim().max(500, "Komentar maksimal 500 karakter"),
});

/** Kirim ulasan baru, atau perbarui ulasan yang sudah ada. Satu pesanan paling banyak satu ulasan. */
export async function saveReview(code: string, _previous: FormState, formData: FormData): Promise<FormState> {
  if (!(await canOpenBooking(code))) redirect(`/cek-pesanan?kode=${encodeURIComponent(code)}&info=akses`);
  const booking = await getBooking(code);
  if (!booking) redirect("/cek-pesanan");

  const values = formValues(formData, ["rating", "comment"]);
  const parsed = reviewSchema.safeParse(values);
  if (!parsed.success) return { values, errors: fieldErrors(parsed.error) };
  const review = { rating: Number(parsed.data.rating), comment: parsed.data.comment || null };
  const db = createAdminClient();

  if (booking.review) {
    const { error } = await db.from("reviews").update(review).eq("id", booking.review.id);
    if (error) throw new Error(`Gagal memperbarui ulasan: ${error.message}`);
  } else {
    if (booking.status !== "completed") redirect(`/pesanan/${code}?info=belum-selesai`);
    if (!booking.villaId) redirect(`/pesanan/${code}?info=villa-hilang`);
    const { error } = await db.from("reviews").insert({ ...review, villa_id: booking.villaId, booking_id: booking.id });
    // booking_id unik: klik ganda tidak menghasilkan dua ulasan
    if (error?.code === "23505") redirect(`/pesanan/${code}?info=sudah-diulas`);
    if (error) throw new Error(`Gagal menyimpan ulasan: ${error.message}`);
  }

  // Rating villa dihitung ulang trigger di database. updateTag membuang data yang di-cache, dan revalidatePath
  // menyegarkan halaman villa, beranda, dan daftar villa yang dibuka lagi lewat navigasi di situs. Halaman
  // yang disusun saat build memakai stale-while-revalidate: kunjungan pertama dari browser lain bisa masih
  // mendapat versi lama sekali, setelah itu versi baru.
  updateTag("reviews");
  updateTag("villas");
  if (booking.villaId) revalidatePath(`/villa/${booking.villaId}`);
  revalidatePath("/");
  revalidatePath("/villas");
  redirect(`/pesanan/${code}?info=${booking.review ? "ulasan-diperbarui" : "ulasan-terkirim"}`);
}
