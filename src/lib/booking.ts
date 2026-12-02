// Aturan pesanan yang dipakai halaman dan Server Action (port dari App\Models\Booking di Laravel)

export type BookingStatus = "pending" | "confirmed" | "completed" | "cancelled";

export const STATUS_LABELS: Record<BookingStatus, string> = {
  pending: "Menunggu",
  confirmed: "Dikonfirmasi",
  completed: "Selesai",
  cancelled: "Dibatalkan",
};

/** Pesanan yang masih bisa dibatalkan tamu */
export const CANCELLABLE: BookingStatus[] = ["pending", "confirmed"];

// Tanpa 0/O dan 1/I agar mudah dibaca dan diketik
const CODE_ALPHABET = "23456789ABCDEFGHJKLMNPQRSTUVWXYZ";

/** Kode pesanan baru, mis. BV-7KQ2M9XD */
export function newBookingCode(): string {
  const bytes = crypto.getRandomValues(new Uint8Array(8));
  return `BV-${Array.from(bytes, (byte) => CODE_ALPHABET[byte % CODE_ALPHABET.length]).join("")}`;
}

/** Terima juga kode yang diketik huruf kecil, berspasi, atau tanpa awalan "BV-" */
export function normalizeBookingCode(input: string): string {
  const code = input.replace(/\s+/g, "").toUpperCase();
  return `BV-${code.replace(/^BV-?(?=.{8}$)/, "")}`;
}

/** Tanggal hari ini di Bali (WITA) sebagai YYYY-MM-DD */
export function baliToday(): string {
  return new Intl.DateTimeFormat("en-CA", { timeZone: "Asia/Makassar" }).format(new Date());
}

/** Selisih hari antara dua tanggal YYYY-MM-DD */
export function nightsBetween(checkIn: string, checkOut: string): number {
  return Math.round((Date.parse(`${checkOut}T00:00:00Z`) - Date.parse(`${checkIn}T00:00:00Z`)) / 86_400_000);
}
