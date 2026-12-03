import "server-only";
import { redirect } from "next/navigation";
import { connection } from "next/server";
import { cache } from "react";
import { createAdminClient } from "@/lib/supabase/admin";
import { createSessionClient } from "@/lib/supabase/server";

export type Admin = { id: string; email: string; name: string };

/**
 * Admin yang sedang masuk, atau null. Admin = akun Supabase Auth yang punya baris di tabel profiles.
 * getUser() menanyakan server Auth, jadi sesi yang sudah dicabut langsung ditolak.
 */
export const getAdmin = cache(async (): Promise<Admin | null> => {
  // Hanya saat ada permintaan sungguhan: pustaka Auth membaca jam, yang tidak boleh terjadi saat prerender
  await connection();
  const { data } = await (await createSessionClient()).auth.getUser();
  if (!data.user) return null;

  const { data: profile, error } = await createAdminClient().from("profiles").select("name, role").eq("id", data.user.id).maybeSingle();
  if (error) throw new Error(`Gagal membaca profil admin: ${error.message}`);
  if (!profile || profile.role !== "admin") return null;
  return { id: data.user.id, email: data.user.email ?? "", name: profile.name };
});

/**
 * Wajib dipanggil di awal setiap halaman admin dan setiap Server Action admin: action bisa dipanggil
 * langsung dari luar, jadi menyembunyikan halamannya saja tidak cukup.
 */
export async function requireAdmin(): Promise<Admin> {
  const admin = await getAdmin();
  if (!admin) redirect("/admin/login");
  return admin;
}
