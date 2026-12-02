import "server-only";
import { createClient } from "@supabase/supabase-js";

/**
 * Klien Supabase untuk server, memakai secret key (role service_role) yang melewati RLS.
 * Hanya untuk Server Component, Server Action, dan Route Handler: `server-only` membuat build gagal
 * bila file ini ikut terimpor ke komponen klien, jadi key-nya tidak pernah sampai ke browser.
 */
export function createAdminClient() {
  const url = process.env.NEXT_PUBLIC_SUPABASE_URL;
  const key = process.env.SUPABASE_SECRET_KEY;
  if (!url || !key) {
    throw new Error("NEXT_PUBLIC_SUPABASE_URL dan SUPABASE_SECRET_KEY harus diisi (lihat .env.example).");
  }
  return createClient(url, key, {
    auth: { persistSession: false, autoRefreshToken: false },
  });
}
