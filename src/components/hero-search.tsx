"use client";

import { useRouter } from "next/navigation";
import { villasUrl } from "@/lib/villa-list";

type Option = [value: string, label: string];

// Kolom cari di hero beranda: mengirim filter yang sama dengan /villas (lokasi, harga, rating).
// Pilihan yang kosong tidak ikut ke URL.
export function HeroSearch({ locations, prices, ratings }: { locations: Option[]; prices: Option[]; ratings: Option[] }) {
  const router = useRouter();
  const fields: [id: string, name: string, label: string, placeholder: string, options: Option[]][] = [
    ["h-lokasi", "lokasi", "Lokasi", "Semua lokasi", locations],
    ["h-harga", "harga", "Harga per malam", "Semua harga", prices],
    ["h-rating", "rating", "Rating", "Semua rating", ratings],
  ];

  return (
    <form
      method="GET"
      action="/villas"
      role="search"
      onSubmit={(event) => {
        event.preventDefault();
        const data = new FormData(event.currentTarget);
        router.push(villasUrl({ lokasi: String(data.get("lokasi") ?? ""), harga: String(data.get("harga") ?? ""), rating: String(data.get("rating") ?? "") }));
      }}
      className="relative mx-4 mb-4 grid gap-1 rounded-2xl bg-white/90 p-2 shadow-soft backdrop-blur-sm sm:mx-6 sm:mb-6 lg:absolute lg:bottom-8 lg:left-8 lg:right-[40%] lg:mx-0 lg:mb-0 lg:grid-cols-[1fr_1fr_1fr_auto] lg:items-center lg:rounded-full lg:pl-4"
      data-intro=""
      style={{ "--intro": "420ms" } as React.CSSProperties}
    >
      {fields.map(([id, name, label, placeholder, options], index) => (
        <div key={id} className={`rounded-xl px-3 py-2 lg:rounded-none lg:py-1 ${index > 0 ? "lg:border-l lg:border-palm-900/10" : ""}`}>
          <label htmlFor={id} className="block text-xs font-semibold text-palm-950">
            {label}
          </label>
          <select
            id={id}
            name={name}
            defaultValue=""
            className="-ml-1 mt-0.5 w-full cursor-pointer appearance-none bg-transparent px-1 text-sm text-palm-900/70 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500"
          >
            <option value="">{placeholder}</option>
            {options.map(([value, text]) => (
              <option key={value} value={value}>
                {text}
              </option>
            ))}
          </select>
        </div>
      ))}
      <button
        type="submit"
        className="mt-1 inline-flex items-center justify-center gap-2 rounded-xl bg-palm-950 px-7 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 lg:mt-0 lg:rounded-full"
      >
        Cari villa
      </button>
    </form>
  );
}
