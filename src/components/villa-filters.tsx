"use client";

import { useRouter } from "next/navigation";
import { useEffect, useId, useRef, useState } from "react";
import { Icon } from "@/components/icon";
import { villasUrl, type Filters } from "@/lib/villa-list";

type Group = [name: "harga" | "rating" | "urutkan", title: string, options: [value: string, label: string][]];

/**
 * Bar filter daftar villa: lokasi, pencarian, dan panel harga/rating/urutan yang dibuka dari tombol ikon.
 * Filter baru diterapkan saat Cari atau "Tampilkan villa" ditekan; selama ada pilihan yang berubah tapi
 * belum diterapkan, tombol Cari berwarna clay. Isi kosong tidak ikut ke URL.
 */
export function VillaFilters({
  filters,
  locations,
  groups,
  heading,
}: {
  filters: Filters;
  /** [lokasi, label, jumlah villa yang cocok dengan filter lain] */
  locations: [string, string, number][];
  groups: Group[];
  heading: React.ReactNode;
}) {
  const router = useRouter();
  const form = useRef<HTMLFormElement>(null);
  const panelBox = useRef<HTMLDivElement>(null);
  const toggle = useRef<HTMLButtonElement>(null);
  const panel = useRef<HTMLDivElement>(null);
  // id unik: Next.js bisa menyimpan halaman daftar villa sebelumnya (filter lain) di DOM secara tersembunyi
  const uid = useId();
  const [dirty, setDirty] = useState(false);
  const [open, setOpen] = useState(false);
  const panelActive = (["harga", "rating", "urutkan"] as const).filter((key) => filters[key] !== "").length;
  const total = locations.reduce((sum, [, , count]) => sum + count, 0);
  const knownLocation = filters.lokasi === "" || locations.some(([location]) => location === filters.lokasi);

  // Panel tertutup saat klik di luar
  useEffect(() => {
    if (!open) return;
    const onPointer = (event: PointerEvent) => {
      if (!panelBox.current?.contains(event.target as Node)) setOpen(false);
    };
    document.addEventListener("pointerdown", onPointer);
    return () => document.removeEventListener("pointerdown", onPointer);
  }, [open]);

  const apply = () => {
    const data = new FormData(form.current!);
    const value = (key: string) => String(data.get(key) ?? "").trim();
    router.push(villasUrl({ search: value("search"), lokasi: value("lokasi"), harga: value("harga"), rating: value("rating"), urutkan: value("urutkan") }));
  };

  const pill = "rounded-full border border-palm-900/15 bg-white transition focus:border-palm-700 focus:outline-hidden focus:ring-4 focus:ring-palm-500/10";

  return (
    <>
      {/* Menempel di bawah navbar hanya bila layar cukup lebar dan tinggi. Selalu relative z-30: backdrop-blur
          membuat lapisan tumpuk sendiri, jadi tanpa itu panel filter tertutup kartu villa di bawahnya. */}
      <div className="relative z-30 border-b border-sand-200/60 bg-sand-50/90 backdrop-blur-sm md:[@media(min-height:640px)]:sticky md:[@media(min-height:640px)]:top-[72px]">
        <form
          ref={form}
          role="search"
          method="GET"
          action="/villas"
          onChange={() => setDirty(true)}
          onSubmit={(event) => {
            event.preventDefault();
            apply();
          }}
          className="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-4 sm:flex-nowrap sm:px-6 lg:px-8"
        >
          <label htmlFor={`${uid}-lokasi`} className="sr-only">
            Lokasi
          </label>
          <select id={`${uid}-lokasi`} name="lokasi" defaultValue={filters.lokasi} className={`${pill} h-12 min-w-0 flex-1 cursor-pointer px-5 text-sm text-palm-950 sm:w-auto sm:flex-none`}>
            <option value="">Semua lokasi ({total})</option>
            {locations.map(([location, label, count]) => (
              <option key={location} value={location}>
                {label} ({count})
              </option>
            ))}
            {!knownLocation && (
              // Lokasi dari tautan lama yang sudah tidak punya villa aktif
              <option value={filters.lokasi}>{filters.lokasi} (0)</option>
            )}
          </select>

          <div className="order-first flex h-12 basis-full items-center gap-2 rounded-full border border-palm-900/15 bg-white p-1 pl-5 transition focus-within:border-palm-700 focus-within:ring-4 focus-within:ring-palm-500/10 sm:order-none sm:min-w-0 sm:flex-1 sm:basis-auto">
            <Icon name="find" className="h-5 w-5 opacity-40!" />
            <label htmlFor={`${uid}-search`} className="sr-only">
              Cari villa
            </label>
            <input
              id={`${uid}-search`}
              type="search"
              name="search"
              defaultValue={filters.search}
              placeholder="Cari villa atau lokasi..."
              autoComplete="off"
              className="min-w-0 flex-1 bg-transparent px-1 py-2 text-sm text-palm-950 placeholder:text-palm-900/40 focus:outline-hidden"
            />
            <button
              type="submit"
              data-dirty={dirty || undefined}
              className="inline-flex h-full shrink-0 items-center rounded-full bg-palm-950 px-6 text-sm font-semibold text-sand-50 transition hover:bg-black focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 data-dirty:bg-clay-500 data-dirty:hover:bg-clay-600"
            >
              Cari
            </button>
            <span className="sr-only" aria-live="polite">
              {dirty ? "Pilihan berubah. Tekan Cari untuk menerapkan." : ""}
            </span>
          </div>

          <div
            ref={panelBox}
            className="relative shrink-0"
            onKeyDown={(event) => {
              if (event.key === "Escape" && open) {
                setOpen(false);
                toggle.current?.focus();
              }
            }}
          >
            <button
              ref={toggle}
              type="button"
              onClick={() => setOpen((value) => !value)}
              aria-expanded={open}
              aria-controls={`${uid}-panel`}
              className={`relative flex h-12 w-12 items-center justify-center rounded-full border bg-white transition hover:border-palm-800 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-palm-500/15 aria-expanded:border-palm-800 ${panelActive ? "border-palm-800" : "border-palm-900/15"}`}
            >
              <Icon name="filter" className="h-5 w-5" />
              <span className="sr-only">Filter harga, rating, dan urutan{panelActive ? ` (${panelActive} aktif)` : ""}</span>
              {panelActive > 0 && (
                <span className="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-clay-500 px-1 text-[11px] font-bold leading-none text-white" aria-hidden="true">
                  {panelActive}
                </span>
              )}
            </button>

            {/* Saat bar menempel, tinggi panel dibatasi sisa layar; bila kurang, hanya pilihannya yang di-scroll.
                Panel tetap ada di DOM saat tertutup (hidden), agar pilihannya ikut terkirim bersama form. */}
            <div
              ref={panel}
              id={`${uid}-panel`}
              role="group"
              aria-label="Filter harga, rating, dan urutan"
              hidden={!open}
              className="absolute right-0 top-full z-40 mt-2 flex w-[min(22rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-[20px] border border-sand-200 bg-white shadow-lift md:[@media(min-height:640px)]:max-h-[calc(100dvh-11rem)] [&[hidden]]:hidden"
            >
              <div className="min-h-0 overflow-y-auto p-5">
                {groups.map(([name, title, options], index) => (
                  <div key={name} className={index > 0 ? "mt-5 border-t border-sand-100 pt-5" : ""}>
                    <fieldset>
                      <legend className="text-xs font-semibold text-palm-950">{title}</legend>
                      <div className="mt-2.5 flex flex-wrap gap-2">
                        {options.map(([value, label]) => (
                          <label key={value} className="cursor-pointer">
                            <input type="radio" name={name} value={value} defaultChecked={filters[name] === value} className="peer sr-only" />
                            <span className="inline-flex items-center rounded-full border border-palm-900/15 px-3.5 py-1.5 text-sm text-palm-900/80 transition hover:border-palm-800 peer-checked:border-palm-950 peer-checked:bg-palm-950 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-palm-500 peer-focus-visible:ring-offset-1">
                              {label}
                            </span>
                          </label>
                        ))}
                      </div>
                    </fieldset>
                  </div>
                ))}
              </div>
              <div className="flex shrink-0 items-center justify-between gap-3 border-t border-sand-100 px-5 py-4">
                <button
                  type="button"
                  className="py-2 text-sm font-semibold text-palm-800 underline-offset-4 hover:text-palm-950 hover:underline"
                  onClick={() => {
                    panel.current?.querySelectorAll<HTMLInputElement>('input[type=radio][value=""]').forEach((radio) => (radio.checked = true));
                    setDirty(true);
                  }}
                >
                  Atur ulang
                </button>
                <button type="submit" className="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-sm font-semibold text-sand-50 transition hover:bg-black">
                  Tampilkan villa
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-6 sm:px-6 lg:px-8">
        <h2 id="hasil" className="text-sm text-palm-900/70">
          {heading}
        </h2>
        {dirty && <span className="text-sm font-medium text-clay-700">Tekan Cari untuk menerapkan</span>}
      </div>
    </>
  );
}
