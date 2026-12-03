import { VillaPhotoTransition } from "@/components/page-transition";
import Link from "next/link";
import { areaOf, formatRating, rupiah } from "@/lib/format";
import { photoSrcset, photoUrl } from "@/lib/photo";
import type { Villa } from "@/lib/types";

/**
 * Kartu villa gaya landing: dipakai di beranda ("Villa pilihan"), daftar villa, dan "Villa lainnya"
 * di halaman detail. Kelas tambahan (lebar, snap) lewat className.
 */
export function VillaCard({ villa, className = "", reveal = false }: { villa: Villa; className?: string; reveal?: boolean }) {
  const rated = villa.reviewCount > 0 && villa.rating > 0;
  const url = `/villa/${villa.id}`;
  const src = photoUrl(villa.imageUrl, 800);

  return (
    <article
      className={`relative flex flex-col rounded-[20px] border border-sand-200 bg-white p-3 ${className}`}
      {...(reveal ? { "data-reveal": "" } : {})}
    >
      {/* Tautan foto disembunyikan dari pembaca layar dan tab; tautan utamanya tombol "Lihat villa" */}
      <VillaPhotoTransition id={villa.id}>
        <Link href={url} className="relative block aspect-[4/3] overflow-hidden rounded-2xl bg-sand-200" data-villa-photo={villa.id} tabIndex={-1} aria-hidden="true">
          {src ? (
            <img
              src={src}
              srcSet={photoSrcset(villa.imageUrl, [480, 800, 1200])}
              sizes="(min-width: 1024px) 380px, (min-width: 640px) 50vw, 100vw"
              alt=""
              loading="lazy"
              decoding="async"
              className="h-full w-full object-cover"
            />
          ) : (
            <span className="flex h-full w-full items-center justify-center text-palm-900/30">
              <svg className="h-12 w-12" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10" />
              </svg>
            </span>
          )}
        </Link>
      </VillaPhotoTransition>
      {rated && (
        // Di luar tautan foto (yang disembunyikan dari pembaca layar), agar rating tetap terbaca
        <span className="pointer-events-none absolute left-6 top-6 rounded-full bg-palm-950/80 px-3 py-1 text-xs font-semibold text-white backdrop-blur-sm">
          Rating {formatRating(villa.rating)}
        </span>
      )}
      <div className="flex flex-1 flex-col px-2 pb-2 pt-4">
        {/* Tanpa ikon bintang; villa tanpa ulasan tidak diberi angka 0.0 yang menyesatkan */}
        <p className="text-xs text-palm-900/50">{rated ? `${villa.reviewCount} ulasan` : "Belum ada ulasan"}</p>
        <h3 className="mt-2 truncate text-base font-semibold uppercase tracking-wide text-palm-950">{villa.name}</h3>
        <p className="mt-1 text-xs text-palm-900/55">
          {areaOf(villa.location)} · {villa.bedrooms} kamar tidur · {villa.capacity} tamu
        </p>
        <div className="mt-auto pt-4">
          <div className="flex items-center justify-between gap-3 border-t border-sand-200 pt-4">
            <p className="text-xs text-palm-900/55">
              Mulai
              <span className="block text-base font-semibold text-palm-950">
                <span data-price>{rupiah(villa.pricePerNight)}</span>
                <span className="text-xs font-normal text-palm-900/55"> / malam</span>
              </span>
            </p>
            <Link
              href={url}
              className="inline-flex shrink-0 items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2"
            >
              Lihat villa<span className="sr-only"> {villa.name}</span>
            </Link>
          </div>
        </div>
      </div>
    </article>
  );
}
