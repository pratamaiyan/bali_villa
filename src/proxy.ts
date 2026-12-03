import { createServerClient } from "@supabase/ssr";
import { NextResponse, type NextRequest } from "next/server";
import { sessionCookieOptions, supabaseEnv, TEMPORARY_COOKIE } from "@/lib/supabase/session";

// Hanya untuk /admin: memperbarui token sesi (Server Component tidak bisa menulis cookie) dan mengarahkan
// yang belum masuk ke halaman login. Ini pemeriksaan awal saja; hak admin diperiksa requireAdmin() di
// setiap halaman dan Server Action.
export async function proxy(request: NextRequest) {
  const temporary = request.cookies.has(TEMPORARY_COOKIE);
  const { url, key } = supabaseEnv();
  let response = NextResponse.next({ request });

  const supabase = createServerClient(url, key, {
    cookies: {
      getAll: () => request.cookies.getAll(),
      setAll: (list, headers) => {
        for (const { name, value } of list) request.cookies.set(name, value);
        response = NextResponse.next({ request });
        for (const { name, value, options } of list) response.cookies.set(name, value, sessionCookieOptions(options, temporary));
        for (const [name, value] of Object.entries(headers ?? {})) response.headers.set(name, value);
      },
    },
  });

  const { data } = await supabase.auth.getClaims();
  if (!data?.claims && request.method === "GET" && request.nextUrl.pathname !== "/admin/login") {
    const redirect = NextResponse.redirect(new URL("/admin/login", request.url));
    for (const cookie of response.cookies.getAll()) redirect.cookies.set(cookie);
    return redirect;
  }
  return response;
}

export const config = { matcher: ["/admin", "/admin/:path*"] };
