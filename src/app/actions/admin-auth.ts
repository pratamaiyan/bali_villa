"use server";

import { cookies } from "next/headers";
import { redirect } from "next/navigation";
import { z } from "zod";
import { fieldErrors, formValues, type FormState } from "@/lib/form";
import { TOO_MANY, withinRateLimit } from "@/lib/rate-limit";
import { createAdminClient } from "@/lib/supabase/admin";
import { createSessionClient } from "@/lib/supabase/server";
import { sessionCookieOptions, TEMPORARY_COOKIE } from "@/lib/supabase/session";

// Port dari AuthController di Laravel: hanya admin yang bisa masuk, tanpa pendaftaran

const schema = z.object({
  email: z.string().trim().min(1, "Email harus diisi").pipe(z.email("Format email tidak valid")),
  password: z.string().min(1, "Password harus diisi"),
});
const WRONG = "Email atau password salah";

export async function login(_previous: FormState, formData: FormData): Promise<FormState> {
  // Password tidak pernah dikirim balik ke form
  const { password, ...values } = formValues(formData, ["email", "password", "remember"]);
  if (!(await withinRateLimit("admin-login", 5, 60))) return { values, message: TOO_MANY };

  const parsed = schema.safeParse({ email: values.email, password });
  if (!parsed.success) return { values, errors: fieldErrors(parsed.error) };

  const temporary = values.remember !== "1";
  const supabase = await createSessionClient(temporary);
  const { data, error } = await supabase.auth.signInWithPassword(parsed.data);
  if (error || !data.user) return { values, errors: { email: WRONG } };

  // Akun tanpa baris profiles bukan admin: langsung dikeluarkan, dengan pesan yang sama
  const { data: profile } = await createAdminClient().from("profiles").select("role").eq("id", data.user.id).maybeSingle();
  if (profile?.role !== "admin") {
    await supabase.auth.signOut({ scope: "local" });
    return { values, errors: { email: WRONG } };
  }

  const store = await cookies();
  if (temporary) store.set(TEMPORARY_COOKIE, "1", sessionCookieOptions({ path: "/", sameSite: "lax" as const }, true));
  else store.delete(TEMPORARY_COOKIE);

  redirect("/admin/dashboard?info=masuk");
}

export async function logout(): Promise<void> {
  await (await createSessionClient()).auth.signOut({ scope: "local" });
  (await cookies()).delete(TEMPORARY_COOKIE);
  redirect("/admin/login?info=keluar");
}
