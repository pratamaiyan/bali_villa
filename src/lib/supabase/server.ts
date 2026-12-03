import "server-only";
import { createServerClient } from "@supabase/ssr";
import { cookies } from "next/headers";
import { sessionCookieOptions, supabaseEnv, TEMPORARY_COOKIE } from "@/lib/supabase/session";

/**
 * Klien Supabase Auth untuk sesi admin (publishable key + cookie). Hanya untuk login dan memeriksa siapa
 * yang masuk; data dibaca dan ditulis lewat createAdminClient().
 * temporary: diisi saat login untuk pilihan "Ingat saya"; selain itu dibaca dari cookie penanda.
 */
export async function createSessionClient(temporary?: boolean) {
  const store = await cookies();
  const { url, key } = supabaseEnv();
  const short = temporary ?? store.has(TEMPORARY_COOKIE);

  return createServerClient(url, key, {
    cookies: {
      getAll: () => store.getAll(),
      setAll: (list) => {
        try {
          for (const { name, value, options } of list) store.set(name, value, sessionCookieOptions(options, short));
        } catch {
          // Server Component tidak boleh menulis cookie; pembaruan token dilakukan proxy.ts
        }
      },
    },
  });
}
