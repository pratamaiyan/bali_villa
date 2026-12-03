import type { Metadata } from "next";
import { redirect } from "next/navigation";
import { Suspense } from "react";
import { LoginForm } from "@/components/admin/login-form";
import { Flash } from "@/components/flash";
import { getAdmin } from "@/lib/admin/auth";
import { card } from "@/lib/admin/ui";

export const metadata: Metadata = { title: "Masuk" };

// Admin yang sudah masuk tidak perlu mengisi form lagi
async function SkipIfSignedIn() {
  if (await getAdmin()) redirect("/admin/dashboard");
  return null;
}

// Halaman berdiri sendiri, tanpa tautan ke situs tamu
export default function LoginPage() {
  return (
    <main className="flex min-h-screen items-center justify-center px-4 py-10">
      <Suspense fallback={null}>
        <SkipIfSignedIn />
      </Suspense>
      <div className={`${card} w-full max-w-md p-7 sm:p-9`}>
        <h1 className="font-display text-3xl font-semibold tracking-tight text-palm-900">Masuk Admin</h1>
        <p className="mt-2 mb-7 text-sm text-palm-900/70">Khusus pengelola Bali Villa.</p>
        <LoginForm />
      </div>
      <Suspense fallback={null}>
        <Flash />
      </Suspense>
    </main>
  );
}
