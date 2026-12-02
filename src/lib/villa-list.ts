// Penyaringan daftar villa (/villas), port dari VillaController::index di Laravel.
// Hanya nilai filter yang dikenali yang dipakai; nilai lain diabaikan tanpa error.
import type { Villa } from "./types";

export const PRICE_RANGES: Record<string, [number | null, number | null]> = {
  "0-500": [null, 500_000],
  "500-1000": [500_000, 1_000_000],
  "1000-2000": [1_000_000, 2_000_000],
  "2000+": [2_000_000, null],
};
export const MIN_RATINGS = ["4", "3", "2"];
export const SORTS = ["price_asc", "price_desc", "rating"];
export const PER_PAGE = 6;

export type Filters = { search: string; lokasi: string; harga: string; rating: string; urutkan: string };
export const NO_FILTERS: Filters = { search: "", lokasi: "", harga: "", rating: "", urutkan: "" };

type SearchParams = Record<string, string | string[] | undefined>;

/** Filter dari query string; ?search[]=x atau ?harga=asal diabaikan */
export function parseFilters(params: SearchParams): Filters {
  const text = (key: string) => {
    const value = params[key];
    return typeof value === "string" ? value.trim() : "";
  };
  return {
    search: text("search"),
    lokasi: text("lokasi"),
    harga: text("harga") in PRICE_RANGES ? text("harga") : "",
    rating: MIN_RATINGS.includes(text("rating")) ? text("rating") : "",
    urutkan: SORTS.includes(text("urutkan")) ? text("urutkan") : "",
  };
}

export function parsePage(params: SearchParams): number {
  const value = params.page;
  const page = typeof value === "string" ? Number.parseInt(value, 10) : 1;
  return Number.isFinite(page) && page > 0 ? page : 1;
}

/** URL daftar villa dengan filter tertentu; nilai kosong dibuang agar URL rapi */
export function villasUrl(filters: Partial<Filters> & { page?: number }): string {
  const params = new URLSearchParams();
  for (const [key, value] of Object.entries(filters)) {
    if (value !== "" && value !== undefined && value !== null && !(key === "page" && value === 1)) params.set(key, String(value));
  }
  const query = params.toString();
  return query ? `/villas?${query}` : "/villas";
}

export type VillaList = {
  villas: Villa[];
  total: number;
  page: number;
  lastPage: number;
  firstItem: number;
  lastItem: number;
  /** Lokasi villa aktif beserta jumlah villa yang cocok dengan pencarian, harga, dan rating (bukan lokasi) */
  locationCounts: [string, number][];
};

export function listVillas(all: Villa[], filters: Filters, page: number): VillaList {
  const search = filters.search.toLowerCase();
  const [min, max] = PRICE_RANGES[filters.harga] ?? [null, null];
  const minRating = filters.rating ? Number(filters.rating) : null;

  // Pencarian, harga, dan rating. Lokasi diterapkan belakangan agar jumlah per lokasi mengikuti filter lain.
  const base = all.filter(
    (villa) =>
      (!search || [villa.name, villa.location, villa.description].some((field) => field.toLowerCase().includes(search))) &&
      (min === null || villa.pricePerNight >= min) &&
      (max === null || villa.pricePerNight < max) &&
      (minRating === null || villa.rating >= minRating),
  );

  const locations = [...new Set(all.map((villa) => villa.location).filter((location) => location.trim() !== ""))].sort((a, b) =>
    a.localeCompare(b, "id", { sensitivity: "base" }),
  );
  const locationCounts = locations.map((location) => [location, base.filter((villa) => villa.location === location).length] as [string, number]);

  const matching = base.filter((villa) => !filters.lokasi || villa.location === filters.lokasi);
  const byNewest = (a: Villa, b: Villa) => b.createdAt.localeCompare(a.createdAt) || b.id - a.id;
  const sorters: Record<string, (a: Villa, b: Villa) => number> = {
    price_asc: (a, b) => a.pricePerNight - b.pricePerNight || b.id - a.id,
    price_desc: (a, b) => b.pricePerNight - a.pricePerNight || b.id - a.id,
    rating: (a, b) => b.rating - a.rating || b.reviewCount - a.reviewCount || b.id - a.id,
  };
  matching.sort(sorters[filters.urutkan] ?? byNewest);

  const total = matching.length;
  const lastPage = Math.max(1, Math.ceil(total / PER_PAGE));
  const start = (page - 1) * PER_PAGE;
  const villas = matching.slice(start, start + PER_PAGE);
  return {
    villas,
    total,
    page,
    lastPage,
    firstItem: villas.length ? start + 1 : 0,
    lastItem: start + villas.length,
    locationCounts,
  };
}
