import { PageTransition } from "@/components/page-transition";
import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { Footer } from "@/components/footer";
import { Motion } from "@/components/motion";
import { Navbar } from "@/components/navbar";

export const metadata: Metadata = { title: "Halaman tidak ditemukan" };

// Juga tampil untuk villa yang dinonaktifkan admin. Halaman ini berada di luar layout (site),
// jadi navbar dan footer dipasang di sini.
export default function NotFound() {
  return (
    <PageTransition>
      <Navbar />
      <main>
        <section className="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
          <p className="text-sm text-palm-900/55">Kesalahan 404</p>
          <h1 className="mt-4 max-w-3xl text-4xl font-bold uppercase leading-[1.05] tracking-tight text-palm-950 sm:text-6xl">Halaman ini tidak ditemukan.</h1>
          <p className="mt-6 max-w-xl leading-relaxed text-palm-900/70">
            Tautannya mungkin salah ketik, atau villa yang Anda cari sudah tidak tersedia. Villa lain yang bisa dipesan ada di daftar villa.
          </p>
          <div className="mt-10 flex flex-wrap gap-3">
            <Link href="/villas" className="inline-flex items-center rounded-full bg-palm-950 px-6 py-3 text-sm font-semibold text-sand-50 transition hover:bg-black">
              Lihat daftar villa
            </Link>
            <Link href="/" className="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-6 py-3 text-sm font-semibold text-palm-950 transition hover:border-palm-900">
              Ke beranda
            </Link>
          </div>
        </section>
      </main>
      <Footer />
      <Suspense fallback={null}>
        <Motion />
      </Suspense>
    </PageTransition>
  );
}
