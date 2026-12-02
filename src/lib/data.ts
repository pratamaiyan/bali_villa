import "server-only";
import { cacheLife, cacheTag } from "next/cache";
import { createAdminClient } from "@/lib/supabase/admin";
import type { Review, Villa } from "@/lib/types";

// Data untuk halaman tamu. Hasilnya di-cache ("use cache") dan diberi tag, jadi saat admin mengubah villa
// atau ada ulasan baru (tahap berikutnya) cukup panggil revalidateTag("villas") / revalidateTag("reviews").

type VillaRow = {
  id: number;
  name: string;
  location: string;
  description: string;
  price_per_night: number | string;
  bedrooms: number;
  bathrooms: number;
  capacity: number;
  amenities: string[] | null;
  rules: string | null;
  cancellation_policy: string | null;
  image_url: string | null;
  rating: number | string;
  review_count: number;
  created_at: string;
};

const VILLA_COLUMNS =
  "id, name, location, description, price_per_night, bedrooms, bathrooms, capacity, amenities, rules, cancellation_policy, image_url, rating, review_count, created_at";

function toVilla(row: VillaRow): Villa {
  return {
    id: row.id,
    name: row.name,
    location: row.location,
    description: row.description,
    pricePerNight: Number(row.price_per_night),
    bedrooms: row.bedrooms,
    bathrooms: row.bathrooms,
    capacity: row.capacity,
    amenities: row.amenities ?? [],
    rules: row.rules,
    cancellationPolicy: row.cancellation_policy,
    imageUrl: row.image_url,
    rating: Number(row.rating),
    reviewCount: row.review_count,
    createdAt: row.created_at,
  };
}

/**
 * Semua villa aktif, terbaru dulu. Katalognya kecil, jadi halaman menyaring dan mengurutkan sendiri dari
 * daftar ini (lihat lib/villa-list.ts) alih-alih menyusun query berbeda untuk setiap filter.
 */
export async function getActiveVillas(): Promise<Villa[]> {
  "use cache";
  cacheLife("hours");
  cacheTag("villas");

  const { data, error } = await createAdminClient()
    .from("villas")
    .select(VILLA_COLUMNS)
    .eq("is_active", true)
    .order("created_at", { ascending: false })
    .order("id", { ascending: false });
  if (error) throw new Error(`Gagal membaca villa: ${error.message}`);
  return (data as VillaRow[]).map(toVilla);
}

/** Villa aktif dengan id tertentu, atau null (villa nonaktif juga null: halamannya 404 bagi tamu) */
export async function getActiveVilla(id: number): Promise<Villa | null> {
  const villas = await getActiveVillas();
  return villas.find((villa) => villa.id === id) ?? null;
}

type ReviewRow = {
  id: number;
  villa_id: number;
  rating: number | string;
  comment: string | null;
  created_at: string;
  booking: { name: string } | null;
  villa: { name: string } | null;
};

/** Semua ulasan, terbaru dulu, dengan nama pemesan dan nama villanya */
export async function getReviews(): Promise<Review[]> {
  "use cache";
  cacheLife("hours");
  cacheTag("reviews");

  const { data, error } = await createAdminClient()
    .from("reviews")
    .select("id, villa_id, rating, comment, created_at, booking:bookings(name), villa:villas(name)")
    .order("created_at", { ascending: false })
    .order("id", { ascending: false });
  if (error) throw new Error(`Gagal membaca ulasan: ${error.message}`);
  return (data as unknown as ReviewRow[]).map((row) => ({
    id: row.id,
    villaId: row.villa_id,
    villaName: row.villa?.name ?? null,
    reviewer: row.booking?.name?.trim() || "Tamu",
    rating: Number(row.rating),
    comment: row.comment?.trim() || null,
    createdAt: row.created_at,
  }));
}

/** Jumlah dan rata-rata semua ulasan (rata-rata null bila belum ada ulasan) */
export async function getReviewSummary(): Promise<{ count: number; average: number | null }> {
  const reviews = await getReviews();
  if (reviews.length === 0) return { count: 0, average: null };
  return { count: reviews.length, average: reviews.reduce((sum, r) => sum + r.rating, 0) / reviews.length };
}
