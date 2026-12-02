import { Suspense } from "react";
import { connection } from "next/server";
import { createAdminClient } from "@/lib/supabase/admin";

// Halaman sementara selama migrasi: memeriksa koneksi ke Supabase.
// Diganti beranda sungguhan pada tahap 2.
export default function Home() {
  return (
    <main className="mx-auto w-full max-w-xl px-6 py-24">
      <h1 className="text-3xl font-semibold tracking-tight">Bali Villa</h1>
      <p className="mt-2 text-sm opacity-70">
        Versi Next.js sedang dibangun. Halaman ini hanya memeriksa koneksi ke Supabase.
      </p>
      <Suspense fallback={<p className="mt-8 text-sm opacity-70">Memeriksa koneksi…</p>}>
        <DatabaseStatus />
      </Suspense>
    </main>
  );
}

const TABLES = ["villas", "bookings", "reviews", "contact_messages"] as const;

async function DatabaseStatus() {
  // Selalu dibaca saat halaman dibuka, tidak di-cache saat build
  await connection();

  let counts: (readonly [string, number])[];
  try {
    const supabase = createAdminClient();
    counts = await Promise.all(
      TABLES.map(async (table) => {
        const { count, error } = await supabase.from(table).select("*", { count: "exact", head: true });
        if (error) throw new Error(`${table}: ${error.message}`);
        return [table, count ?? 0] as const;
      }),
    );
  } catch (error) {
    return (
      <p className="mt-8 rounded-lg bg-red-50 p-4 text-sm text-red-700">
        Belum terhubung ke Supabase: {error instanceof Error ? error.message : String(error)}
      </p>
    );
  }

  return (
    <dl className="mt-8 divide-y divide-black/10 rounded-lg border border-black/10">
      {counts.map(([table, count]) => (
        <div key={table} className="flex justify-between px-4 py-3 text-sm">
          <dt className="font-mono">{table}</dt>
          <dd>{count} baris</dd>
        </div>
      ))}
    </dl>
  );
}
