import { PageTransition } from "@/components/page-transition";
import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { LookupForm } from "@/components/lookup-form";

export const metadata: Metadata = { title: "Cek Pesanan" };

const linkClass = "font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800";

// Kode dari tautan (?kode=...), mis. dari halaman pesanan yang dibuka tanpa akses
async function LookupWithCode({ searchParams }: { searchParams: PageProps<"/cek-pesanan">["searchParams"] }) {
  const kode = (await searchParams).kode;
  return <LookupForm code={typeof kode === "string" ? kode.slice(0, 20) : ""} />;
}

export default function LookupPage({ searchParams }: PageProps<"/cek-pesanan">) {
  return (
    <PageTransition>
    <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
      <div className="grid gap-12 lg:grid-cols-12 lg:items-start lg:gap-10">
        <div className="lg:col-span-5">
          <h1 className="text-4xl font-bold uppercase leading-none tracking-tight text-palm-950 sm:text-5xl" data-reveal="mist">
            Cek pesanan
          </h1>
          <p className="mt-6 max-w-md leading-relaxed text-palm-900/70" data-reveal="">
            Masukkan email dan kode pesanan untuk melihat status, membatalkan, atau memberi ulasan.
          </p>

          <dl className="mt-10 max-w-md space-y-3 text-sm">
            <div className="rounded-[20px] border border-sand-200 bg-white p-5" data-reveal="">
              <dt className="font-semibold text-palm-950">Di mana kode pesanan saya?</dt>
              <dd className="mt-1.5 leading-relaxed text-palm-900/70">
                Kode muncul di halaman pesanan begitu Anda memesan, dan tertulis lagi di email saat pesanan dikonfirmasi. Bentuknya seperti{" "}
                <span className="whitespace-nowrap font-semibold text-palm-950">BV-7K2M9QXA</span>.
              </dd>
            </div>
            <div className="rounded-[20px] border border-sand-200 bg-white p-5" data-reveal="">
              <dt className="font-semibold text-palm-950">Kode hilang?</dt>
              <dd className="mt-1.5 leading-relaxed text-palm-900/70">
                <Link href="/contact?subjek=booking#kirim-pesan" className={linkClass}>
                  Hubungi kami
                </Link>{" "}
                dari email yang dipakai saat memesan.
              </dd>
            </div>
          </dl>
        </div>

        <div className="lg:col-span-6 lg:col-start-7">
          <Suspense fallback={<LookupForm code="" />}>
            <LookupWithCode searchParams={searchParams} />
          </Suspense>
        </div>
      </div>
    </section>
    </PageTransition>
  );
}
