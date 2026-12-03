import { PageTransition } from "@/components/page-transition";
import type { Metadata } from "next";
import Link from "next/link";
import { redirect } from "next/navigation";
import { Suspense } from "react";
import { VillaCard } from "@/components/villa-card";
import { VillaFilters } from "@/components/villa-filters";
import { getActiveVillas } from "@/lib/data";
import { areaOf, areaPhrase } from "@/lib/format";
import { unsplash } from "@/lib/photo";
import type { Villa } from "@/lib/types";
import { listVillas, parseFilters, parsePage, villasUrl, type Filters } from "@/lib/villa-list";

export const metadata: Metadata = { title: "Semua Villa" };

const PRICE_LABELS: [string, string][] = [
  ["0-500", "< Rp 500 rb"],
  ["500-1000", "Rp 500 rb - 1 jt"],
  ["1000-2000", "Rp 1 - 2 jt"],
  ["2000+", "Rp 2 jt+"],
];
const RATING_LABELS: [string, string][] = [
  ["4", "4+ bintang"],
  ["3", "3+ bintang"],
  ["2", "2+ bintang"],
];
const SORT_LABELS: [string, string][] = [
  ["", "Terbaru"],
  ["price_asc", "Termurah"],
  ["price_desc", "Termahal"],
  ["rating", "Rating tertinggi"],
];
const BANNER = "1559628233-100c798642d4";

export default async function VillasPage({ searchParams }: PageProps<"/villas">) {
  // Banner hanya memakai data yang di-cache, jadi ikut tersusun lebih dulu; filter dan hasilnya
  // bergantung pada query string, jadi menyusul di dalam Suspense
  const villas = await getActiveVillas();
  const names = [...new Set(villas.map((villa) => areaOf(villa.location)).filter(Boolean))];

  return (
    <PageTransition>
      <section className="px-4 pt-6 sm:px-6 lg:px-8">
        <div className="relative isolate mx-auto flex min-h-[14rem] max-w-7xl items-end overflow-hidden rounded-[28px] bg-palm-900 px-6 py-9 sm:min-h-[17rem] sm:px-10">
          <img
            src={unsplash(BANNER, 1600, 600)}
            srcSet={`${unsplash(BANNER, 800, 500)} 800w, ${unsplash(BANNER, 1600, 600)} 1600w`}
            sizes="(min-width: 1280px) 1216px, 100vw"
            alt="Sawah berundak Tegallalang di utara Ubud, dilihat dari udara"
            className="absolute inset-0 -z-10 h-full w-full object-cover"
            fetchPriority="high"
          />
          <div className="absolute inset-0 -z-10 bg-linear-to-t from-palm-950/75 via-palm-950/30 to-palm-950/10" />
          <div>
            <p className="text-sm text-sand-100/85" data-intro="" style={{ "--intro": "80ms" } as React.CSSProperties}>
              {villas.length > 0 ? `${villas.length} villa di ${areaPhrase(names)}` : "Koleksi villa sedang kami siapkan"}
            </p>
            <h1 className="mt-2 text-4xl font-bold uppercase leading-none tracking-tight text-white sm:text-5xl" data-intro="mist" style={{ "--intro": "160ms" } as React.CSSProperties}>
              Semua villa
            </h1>
          </div>
        </div>
      </section>

      <Suspense fallback={<ResultsFallback />}>
        <VillaResults villas={villas} searchParams={searchParams} />
      </Suspense>
    </PageTransition>
  );
}

function ResultsFallback() {
  return (
    <div className="mx-auto max-w-7xl px-4 pb-24 pt-24 sm:px-6 lg:px-8">
      <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3" aria-hidden="true">
        {[0, 1, 2].map((i) => (
          <div key={i} className="h-[26rem] animate-pulse rounded-[20px] border border-sand-200 bg-white" />
        ))}
      </div>
    </div>
  );
}

async function VillaResults({ villas, searchParams }: { villas: Villa[]; searchParams: PageProps<"/villas">["searchParams"] }) {
  const params = await searchParams;
  const filters = parseFilters(params);
  const page = parsePage(params);
  const list = listVillas(villas, filters, page);

  // Halaman di luar jangkauan (mis. setelah filter mengecil): ke halaman terakhir
  if (list.villas.length === 0 && page > 1 && list.total > 0) {
    redirect(villasUrl({ ...filters, page: list.lastPage }));
  }

  // "Ubud, Bali" -> "Ubud"; bila dua lokasi berbeda jadi sama setelah dipendekkan, tampilkan lengkap
  const areaUses = new Map<string, number>();
  for (const [location] of list.locationCounts) areaUses.set(areaOf(location), (areaUses.get(areaOf(location)) ?? 0) + 1);
  const locationLabel = (location: string) => ((areaUses.get(areaOf(location)) ?? 0) > 1 ? location : areaOf(location));

  const chips: [keyof Filters, string][] = [];
  if (filters.search) chips.push(["search", `“${filters.search}”`]);
  if (filters.lokasi) chips.push(["lokasi", locationLabel(filters.lokasi)]);
  if (filters.harga) chips.push(["harga", PRICE_LABELS.find(([value]) => value === filters.harga)?.[1] ?? filters.harga]);
  if (filters.rating) chips.push(["rating", RATING_LABELS.find(([value]) => value === filters.rating)?.[1] ?? filters.rating]);

  const strong = "font-semibold text-palm-950";
  const heading =
    villas.length === 0 ? (
      "Belum ada villa yang tersedia"
    ) : list.lastPage > 1 ? (
      <>
        Menampilkan <span className={strong}>{list.firstItem}–{list.lastItem}</span> dari <span className={strong}>{list.total}</span> villa
      </>
    ) : (
      <>
        Menampilkan <span className={strong}>{list.total}</span> villa
      </>
    );

  const pageLink = "inline-flex h-10 items-center gap-2 rounded-full border border-palm-900/15 bg-white px-4 text-sm font-semibold text-palm-950 transition hover:border-palm-900";
  const arrow = (dir: "left" | "right") => (
    <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
      <path strokeLinecap="round" strokeLinejoin="round" d={dir === "left" ? "M19 12H5m6 6l-6-6 6-6" : "M5 12h14m-6-6l6 6-6 6"} />
    </svg>
  );

  return (
    <>
      {/* key: setelah filter diterapkan, isian dan tanda "belum diterapkan" mulai dari awal lagi */}
      <VillaFilters
        key={JSON.stringify(filters)}
        filters={filters}
        locations={list.locationCounts.map(([location, count]) => [location, locationLabel(location), count])}
        groups={[
          ["harga", "Harga per malam", [["", "Semua harga"], ...PRICE_LABELS]],
          ["rating", "Rating", [["", "Semua rating"], ...RATING_LABELS]],
          ["urutkan", "Urutkan", SORT_LABELS],
        ]}
        heading={heading}
      />

      <section className="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8" aria-labelledby="hasil">
        {chips.length > 0 && (
          <div className="-mt-1 mb-8 flex flex-wrap items-center gap-2">
            {chips.map(([key, label]) => (
              <Link
                key={key}
                href={villasUrl({ ...filters, [key]: "" })}
                className="group/chip inline-flex items-center gap-1.5 rounded-full border border-palm-900/15 bg-white py-1.5 pl-4 pr-3 text-sm text-palm-950 transition hover:border-palm-800"
              >
                <span className="sr-only">Hapus filter</span>
                {label}
                <svg className="h-3.5 w-3.5 text-palm-900/45 transition group-hover/chip:text-palm-950" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24" aria-hidden="true">
                  <path strokeLinecap="round" strokeLinejoin="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
              </Link>
            ))}
            <Link href={villasUrl({ urutkan: filters.urutkan })} className="ml-1 inline-flex py-1.5 text-sm font-semibold text-palm-800 underline-offset-4 hover:text-palm-950 hover:underline">
              Reset filter
            </Link>
          </div>
        )}

        {list.villas.length > 0 ? (
          <>
            <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {list.villas.map((villa) => (
                <VillaCard key={villa.id} villa={villa} reveal />
              ))}
            </div>

            {list.lastPage > 1 && (
              <nav aria-label="Halaman daftar villa" className="mt-14 flex items-center justify-between gap-4">
                {list.page <= 1 ? (
                  <span className={`${pageLink} pointer-events-none opacity-40`} aria-disabled="true">
                    {arrow("left")} Sebelumnya
                  </span>
                ) : (
                  <Link href={villasUrl({ ...filters, page: list.page - 1 })} rel="prev" className={pageLink}>
                    {arrow("left")} Sebelumnya
                  </Link>
                )}

                <p className="text-sm text-palm-900/60 sm:hidden">
                  Halaman {list.page} dari {list.lastPage}
                </p>
                <ul role="list" className="hidden items-center gap-1.5 sm:flex">
                  {Array.from({ length: list.lastPage }, (_, i) => i + 1).map((number) => (
                    <li key={number}>
                      {number === list.page ? (
                        <span aria-current="page" className="flex h-10 min-w-10 items-center justify-center rounded-full bg-palm-950 px-3 text-sm font-semibold text-white">
                          {number}
                        </span>
                      ) : (
                        <Link href={villasUrl({ ...filters, page: number })} className="flex h-10 min-w-10 items-center justify-center rounded-full px-3 text-sm font-semibold text-palm-900/70 transition hover:bg-white hover:text-palm-950">
                          <span className="sr-only">Halaman</span> {number}
                        </Link>
                      )}
                    </li>
                  ))}
                </ul>

                {list.page < list.lastPage ? (
                  <Link href={villasUrl({ ...filters, page: list.page + 1 })} rel="next" className={pageLink}>
                    Berikutnya {arrow("right")}
                  </Link>
                ) : (
                  <span className={`${pageLink} pointer-events-none opacity-40`} aria-disabled="true">
                    Berikutnya {arrow("right")}
                  </span>
                )}
              </nav>
            )}
          </>
        ) : (
          <div className="rounded-[20px] border border-sand-200 bg-white px-6 py-14 text-center sm:py-16" data-reveal="">
            {villas.length === 0 ? (
              <>
                <p className="text-2xl font-semibold text-palm-950">Koleksi villa sedang kami siapkan.</p>
                <p className="mx-auto mt-3 max-w-md text-sm leading-relaxed text-palm-900/70">
                  Silakan kembali lagi nanti, atau{" "}
                  <Link href="/contact" className="font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 hover:decoration-palm-800">
                    tanyakan kepada kami
                  </Link>
                  .
                </p>
              </>
            ) : (
              <>
                <p className="text-2xl font-semibold text-palm-950">Tidak ada villa yang cocok.</p>
                <p className="mx-auto mt-3 max-w-md text-sm leading-relaxed text-palm-900/70">Hapus salah satu filter di atas, atau coba kata kunci lain.</p>
                <Link href="/villas" className="mt-7 inline-flex items-center rounded-full bg-palm-950 px-6 py-3 text-sm font-semibold text-sand-50 transition hover:bg-black">
                  Lihat semua villa
                </Link>
              </>
            )}
          </div>
        )}
      </section>
    </>
  );
}
