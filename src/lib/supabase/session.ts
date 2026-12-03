// Pengaturan cookie sesi admin, dipakai bersama oleh lib/supabase/server.ts dan proxy.ts

/** Penanda "Ingat saya" tidak dicentang: cookie sesi hilang saat browser ditutup */
export const TEMPORARY_COOKIE = "bv_admin_sementara";

type Options = Record<string, unknown> & { maxAge?: number; expires?: Date };

export function sessionCookieOptions<T extends Options>(options: T, temporary: boolean): T & { httpOnly: boolean; secure: boolean } {
  const secured = { ...options, httpOnly: true, secure: process.env.NODE_ENV === "production" };
  // maxAge 0 adalah perintah hapus, jadi dibiarkan
  if (temporary && secured.maxAge !== 0) {
    delete secured.maxAge;
    delete secured.expires;
  }
  return secured;
}

export function supabaseEnv(): { url: string; key: string } {
  const url = process.env.NEXT_PUBLIC_SUPABASE_URL;
  const key = process.env.NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY;
  if (!url || !key) {
    throw new Error("NEXT_PUBLIC_SUPABASE_URL dan NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY harus diisi (lihat .env.example).");
  }
  return { url, key };
}
