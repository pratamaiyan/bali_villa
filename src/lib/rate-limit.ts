import "server-only";
import { createHash } from "node:crypto";
import { headers } from "next/headers";
import { createAdminClient } from "@/lib/supabase/admin";

/**
 * Batasi jumlah kiriman per pengunjung (pengganti throttle:5,1,contact di Laravel). Penghitungnya fungsi
 * rate_limit_hit di Supabase; kuncinya cakupan + hash alamat IP, jadi IP aslinya tidak disimpan.
 * Bila database tidak bisa dihubungi, kiriman tetap diizinkan (lebih baik daripada memblokir tamu).
 */
export async function withinRateLimit(scope: string, max: number, windowSeconds: number): Promise<boolean> {
  const list = await headers();
  const ip = list.get("x-forwarded-for")?.split(",")[0]?.trim() || list.get("x-real-ip") || "tanpa-ip";
  const hashed = createHash("sha256")
    .update(`${process.env.BOOKING_COOKIE_SECRET ?? ""}:${ip}`)
    .digest("base64url")
    .slice(0, 32);

  const { data, error } = await createAdminClient().rpc("rate_limit_hit", {
    p_key: `${scope}:${hashed}`,
    p_max: max,
    p_window_seconds: windowSeconds,
  });
  if (error) {
    console.error(`Pembatas kiriman (${scope}) gagal:`, error.message);
    return true;
  }
  return data === true;
}

export const TOO_MANY = "Terlalu banyak percobaan. Coba lagi dalam satu menit.";
