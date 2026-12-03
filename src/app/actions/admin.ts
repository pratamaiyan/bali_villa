"use server";

import { revalidatePath, updateTag } from "next/cache";
import { redirect } from "next/navigation";
import { z } from "zod";
import { requireAdmin } from "@/lib/admin/auth";
import { getBookingById } from "@/lib/admin/data";
import { STATUS_LABELS, type BookingStatus } from "@/lib/booking";
import { sendBookingConfirmed } from "@/lib/email";
import { fieldErrors, formValues, type FormState } from "@/lib/form";
import { createAdminClient } from "@/lib/supabase/admin";

// Port dari AdminController di Laravel. Setiap action memanggil requireAdmin() lebih dulu.

function fail(what: string, error: { message: string }): never {
  throw new Error(`Gagal ${what}: ${error.message}`);
}

const validId = (id: number) => Number.isSafeInteger(id) && id > 0;

// ---------- Pesanan ----------

export async function updateBookingStatus(id: number, formData: FormData): Promise<void> {
  await requireAdmin();
  const status = String(formData.get("status") ?? "") as BookingStatus;
  if (!validId(id) || !Object.hasOwn(STATUS_LABELS, status)) redirect("/admin/bookings");

  const db = createAdminClient();
  // Hanya baris yang statusnya benar-benar berubah, agar dua klik tidak mengirim dua email
  const { data, error } = await db.from("bookings").update({ status }).eq("id", id).neq("status", status).select("id");
  if (error) fail("mengubah status", error);
  revalidatePath("/admin", "layout");

  let info = "status-diubah";
  if (status === "confirmed" && data.length) {
    const booking = await getBookingById(id);
    const result = booking ? await sendBookingConfirmed(booking) : "failed";
    info = result === "sent" ? "email-terkirim" : result === "not-configured" ? "email-belum-diatur" : "email-gagal";
  }
  redirect(`/admin/booking/${id}?info=${info}`);
}

// ---------- Villa ----------

const VILLA_FIELDS = [
  "name",
  "location",
  "description",
  "price_per_night",
  "bedrooms",
  "bathrooms",
  "capacity",
  "amenities",
  "rules",
  "cancellation_policy",
  "image_url",
  "is_active",
];

const wholeNumber = (what: string) =>
  z
    .string()
    .trim()
    .min(1, `${what} harus diisi`)
    .regex(/^\d+$/, `${what} harus berupa angka bulat`)
    .refine((value) => Number(value) >= 1, `${what} minimal 1`)
    .refine((value) => Number(value) <= 100, `${what} maksimal 100`);

const villaSchema = z.object({
  name: z.string().trim().min(1, "Nama villa harus diisi").max(255, "Nama villa maksimal 255 karakter"),
  location: z.string().trim().min(1, "Lokasi villa harus diisi").max(255, "Lokasi villa maksimal 255 karakter"),
  description: z.string().trim().min(1, "Deskripsi villa harus diisi"),
  price_per_night: z
    .string()
    .trim()
    .min(1, "Harga per malam harus diisi")
    .refine((value) => Number.isFinite(Number(value)), "Harga per malam harus berupa angka")
    .refine((value) => Number(value) >= 0, "Harga per malam tidak boleh negatif")
    .refine((value) => Number(value) < 10_000_000_000, "Harga per malam terlalu besar"),
  bedrooms: wholeNumber("Jumlah kamar tidur"),
  bathrooms: wholeNumber("Jumlah kamar mandi"),
  capacity: wholeNumber("Kapasitas tamu"),
  amenities: z.string(),
  rules: z.string().trim(),
  cancellation_policy: z.string().trim(),
  image_url: z
    .string()
    .trim()
    .refine((value) => value === "" || (/^https?:\/\//i.test(value) && URL.canParse(value)), "URL gambar tidak valid"),
});

/** Buang cache villa dan ulasan, lalu segarkan halaman tamu yang memuatnya */
function refreshVillaPages(id: number) {
  updateTag("villas");
  updateTag("reviews");
  revalidatePath("/");
  revalidatePath("/villas");
  revalidatePath(`/villa/${id}`);
  revalidatePath("/about");
  revalidatePath("/admin", "layout");
}

/** id null = villa baru */
export async function saveVilla(id: number | null, _previous: FormState, formData: FormData): Promise<FormState> {
  await requireAdmin();
  const values = formValues(formData, VILLA_FIELDS);
  const parsed = villaSchema.safeParse(values);
  if (!parsed.success) return { values, errors: fieldErrors(parsed.error) };
  const data = parsed.data;

  const row = {
    name: data.name,
    location: data.location,
    description: data.description,
    price_per_night: Number(data.price_per_night),
    bedrooms: Number(data.bedrooms),
    bathrooms: Number(data.bathrooms),
    capacity: Number(data.capacity),
    amenities: data.amenities.split(/[,\r\n]+/).map((item) => item.trim()).filter(Boolean),
    rules: data.rules.split(/[\r\n]+/).map((item) => item.trim()).filter(Boolean).join("\n") || null,
    cancellation_policy: data.cancellation_policy || null,
    image_url: data.image_url || null,
    is_active: values.is_active === "1",
  };

  const table = createAdminClient().from("villas");
  const query = id === null ? table.insert(row) : table.update(row).eq("id", validId(id) ? id : 0);
  const { data: saved, error } = await query.select("id").maybeSingle();
  if (error) fail("menyimpan villa", error);
  if (!saved) redirect("/admin/villas");

  refreshVillaPages(saved.id);
  redirect(`/admin/villas?info=${id === null ? "villa-ditambah" : "villa-diperbarui"}`);
}

/** Hapus permanen: ulasannya ikut terhapus, pesanan tetap ada (villa_id dikosongkan database) */
export async function deleteVilla(id: number): Promise<void> {
  await requireAdmin();
  if (!validId(id)) redirect("/admin/villas");
  const { error } = await createAdminClient().from("villas").delete().eq("id", id);
  if (error) fail("menghapus villa", error);
  refreshVillaPages(id);
  redirect("/admin/villas?info=villa-dihapus");
}

export async function deactivateVilla(id: number): Promise<void> {
  await requireAdmin();
  if (!validId(id)) redirect("/admin/villas");
  const { error } = await createAdminClient().from("villas").update({ is_active: false }).eq("id", id);
  if (error) fail("menonaktifkan villa", error);
  refreshVillaPages(id);
  redirect(`/admin/villa/${id}/edit?info=villa-nonaktif`);
}

// ---------- Pesan masuk ----------

/** Dipanggil saat detail pesan dibuka (tanpa pindah halaman) dan dari tombol di daftar */
export async function markMessageRead(id: number): Promise<void> {
  const admin = await requireAdmin();
  if (!validId(id)) return;
  const { error } = await createAdminClient()
    .from("contact_messages")
    .update({ is_read: true, read_at: new Date().toISOString(), read_by: admin.id })
    .eq("id", id)
    .eq("is_read", false);
  if (error) fail("menandai pesan", error);
  revalidatePath("/admin", "layout");
}

export async function markMessageUnread(id: number): Promise<void> {
  await requireAdmin();
  if (validId(id)) {
    const { error } = await createAdminClient()
      .from("contact_messages")
      .update({ is_read: false, read_at: null, read_by: null })
      .eq("id", id);
    if (error) fail("menandai pesan", error);
    revalidatePath("/admin", "layout");
  }
  redirect("/admin/messages?info=pesan-belum-dibaca");
}

export async function markAllMessagesRead(): Promise<void> {
  const admin = await requireAdmin();
  const { error } = await createAdminClient()
    .from("contact_messages")
    .update({ is_read: true, read_at: new Date().toISOString(), read_by: admin.id })
    .eq("is_read", false);
  if (error) fail("menandai pesan", error);
  revalidatePath("/admin", "layout");
  redirect("/admin/messages?info=pesan-dibaca");
}

export async function deleteMessage(id: number): Promise<void> {
  await requireAdmin();
  if (validId(id)) {
    const { error } = await createAdminClient().from("contact_messages").delete().eq("id", id);
    if (error) fail("menghapus pesan", error);
    revalidatePath("/admin", "layout");
  }
  redirect("/admin/messages?info=pesan-dihapus");
}
