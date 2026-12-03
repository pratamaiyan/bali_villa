import "server-only";
import type { BookingStatus } from "@/lib/booking";
import { createAdminClient } from "@/lib/supabase/admin";

// Data halaman admin. Tidak di-cache: admin harus selalu melihat keadaan terbaru.
// Setiap pemanggil wajib sudah lolos requireAdmin().

export const PER_PAGE = 15;

/** ?page= yang sah (mulai 1) */
export function pageNumber(value: string | string[] | undefined): number {
  const page = Number(Array.isArray(value) ? value[0] : value);
  return Number.isInteger(page) && page > 0 && page < 100_000 ? page : 1;
}

const range = (page: number) => [(page - 1) * PER_PAGE, page * PER_PAGE - 1] as const;

function check<T>(result: { data: T; error: { message: string; code?: string } | null }, what: string): T {
  // PGRST103: halaman di luar jangkauan, cukup dianggap kosong
  if (result.error && result.error.code !== "PGRST103") throw new Error(`Gagal membaca ${what}: ${result.error.message}`);
  return result.data;
}

export type BookingStats = {
  total: number;
  guests: number;
  revenue: number;
  pending: number;
  confirmed: number;
  completed: number;
  cancelled: number;
};

export async function getBookingStats(): Promise<BookingStats> {
  const data = check(await createAdminClient().rpc("admin_booking_stats"), "ringkasan pesanan") as BookingStats;
  return { ...data, revenue: Number(data.revenue) };
}

export type BookingRow = {
  id: number;
  code: string;
  name: string;
  email: string;
  villa_name: string;
  villa_location: string;
  price_per_night: number | string;
  check_in_date: string;
  check_out_date: string;
  number_of_guests: number;
  number_of_nights: number;
  total_price: number | string;
  status: BookingStatus;
  special_requests: string | null;
  created_at: string;
  updated_at: string;
};

export async function listBookings(page: number): Promise<{ rows: BookingRow[]; total: number }> {
  const result = await createAdminClient()
    .from("bookings")
    .select("*", { count: "exact" })
    .order("created_at", { ascending: false })
    .order("id", { ascending: false })
    .range(...range(page));
  return { rows: (check(result, "pesanan") ?? []) as BookingRow[], total: result.count ?? 0 };
}

export async function getBookingById(id: number): Promise<BookingRow | null> {
  return check(await createAdminClient().from("bookings").select("*").eq("id", id).maybeSingle(), "pesanan") as BookingRow | null;
}

export type AdminVilla = {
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
  is_active: boolean;
};

export async function listVillas(page: number): Promise<{ rows: AdminVilla[]; total: number }> {
  const result = await createAdminClient()
    .from("villas")
    .select("*", { count: "exact" })
    .order("created_at", { ascending: false })
    .order("id", { ascending: false })
    .range(...range(page));
  return { rows: (check(result, "villa") ?? []) as AdminVilla[], total: result.count ?? 0 };
}

export async function getVillaById(id: number): Promise<AdminVilla | null> {
  return check(await createAdminClient().from("villas").select("*").eq("id", id).maybeSingle(), "villa") as AdminVilla | null;
}

export async function countVillas(): Promise<{ total: number; active: number }> {
  const db = createAdminClient();
  const [all, active] = await Promise.all([
    db.from("villas").select("id", { count: "exact", head: true }),
    db.from("villas").select("id", { count: "exact", head: true }).eq("is_active", true),
  ]);
  check(all, "villa");
  check(active, "villa");
  return { total: all.count ?? 0, active: active.count ?? 0 };
}

export type MessageRow = {
  id: number;
  name: string;
  email: string;
  phone: string | null;
  subject: string;
  message: string;
  is_read: boolean;
  read_at: string | null;
  created_at: string;
  reader: { name: string } | null;
};

const MESSAGE_COLUMNS = "id, name, email, phone, subject, message, is_read, read_at, created_at, reader:profiles(name)";

export async function listMessages(page: number, unreadOnly: boolean): Promise<{ rows: MessageRow[]; total: number }> {
  let query = createAdminClient().from("contact_messages").select(MESSAGE_COLUMNS, { count: "exact" });
  if (unreadOnly) query = query.eq("is_read", false);
  const result = await query.order("created_at", { ascending: false }).order("id", { ascending: false }).range(...range(page));
  return { rows: (check(result, "pesan") ?? []) as unknown as MessageRow[], total: result.count ?? 0 };
}

export async function getMessageById(id: number): Promise<MessageRow | null> {
  const result = await createAdminClient().from("contact_messages").select(MESSAGE_COLUMNS).eq("id", id).maybeSingle();
  return check(result, "pesan") as unknown as MessageRow | null;
}

export async function countMessages(): Promise<{ total: number; unread: number }> {
  const db = createAdminClient();
  const [all, unread] = await Promise.all([
    db.from("contact_messages").select("id", { count: "exact", head: true }),
    db.from("contact_messages").select("id", { count: "exact", head: true }).eq("is_read", false),
  ]);
  check(all, "pesan");
  check(unread, "pesan");
  return { total: all.count ?? 0, unread: unread.count ?? 0 };
}
