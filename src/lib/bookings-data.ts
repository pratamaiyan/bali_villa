import "server-only";
import type { BookingStatus } from "@/lib/booking";
import { createAdminClient } from "@/lib/supabase/admin";

// Satu pesanan beserta ulasan dan villanya. Tidak di-cache: status pesanan harus selalu terbaru.

export type BookingDetail = {
  id: number;
  code: string;
  villaId: number | null;
  villaName: string;
  villaLocation: string;
  pricePerNight: number;
  name: string;
  email: string;
  checkIn: string;
  checkOut: string;
  guests: number;
  nights: number;
  totalPrice: number;
  status: BookingStatus;
  specialRequests: string | null;
  createdAt: string;
  review: { id: number; rating: number; comment: string | null; createdAt: string } | null;
  /** Villa yang masih ada (aktif atau tidak); null bila sudah dihapus */
  villa: { id: number; name: string; location: string; imageUrl: string | null; pricePerNight: number } | null;
};

type Row = {
  id: number;
  code: string;
  villa_id: number | null;
  villa_name: string;
  villa_location: string;
  price_per_night: number | string;
  name: string;
  email: string;
  check_in_date: string;
  check_out_date: string;
  number_of_guests: number;
  number_of_nights: number;
  total_price: number | string;
  status: BookingStatus;
  special_requests: string | null;
  created_at: string;
  review: ReviewRow | ReviewRow[] | null;
  villa: { id: number; name: string; location: string; image_url: string | null; price_per_night: number | string } | null;
};
type ReviewRow = { id: number; rating: number | string; comment: string | null; created_at: string };

export async function getBooking(code: string): Promise<BookingDetail | null> {
  const { data, error } = await createAdminClient()
    .from("bookings")
    .select("*, review:reviews(id, rating, comment, created_at), villa:villas(id, name, location, image_url, price_per_night)")
    .eq("code", code)
    .maybeSingle();
  if (error) throw new Error(`Gagal membaca pesanan: ${error.message}`);
  if (!data) return null;

  const row = data as unknown as Row;
  // Ulasan satu-ke-satu (booking_id unik); terima juga bentuk array
  const review = Array.isArray(row.review) ? (row.review[0] ?? null) : row.review;
  return {
    id: row.id,
    code: row.code,
    villaId: row.villa_id,
    villaName: row.villa_name,
    villaLocation: row.villa_location,
    pricePerNight: Number(row.price_per_night),
    name: row.name,
    email: row.email,
    checkIn: row.check_in_date,
    checkOut: row.check_out_date,
    guests: row.number_of_guests,
    nights: row.number_of_nights,
    totalPrice: Number(row.total_price),
    status: row.status,
    specialRequests: row.special_requests,
    createdAt: row.created_at,
    review: review ? { id: review.id, rating: Number(review.rating), comment: review.comment, createdAt: review.created_at } : null,
    villa: row.villa
      ? { id: row.villa.id, name: row.villa.name, location: row.villa.location, imageUrl: row.villa.image_url, pricePerNight: Number(row.villa.price_per_night) }
      : null,
  };
}
