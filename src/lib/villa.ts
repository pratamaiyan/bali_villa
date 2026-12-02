// Aturan tentang villa yang dipakai beberapa halaman (port dari App\Models\Villa di Laravel)
import { areaOf } from "./format";
import type { Area, Villa } from "./types";

/** Kawasan yang punya foto dan deskripsi: [ID foto Unsplash, alt, deskripsi] */
export const AREA_INFO: Record<string, [string, string, string]> = {
  ubud: [
    "1555400038-63f5ba517a47",
    "Sawah berundak Tegallalang di utara Ubud",
    "Sawah berundak, hutan, dan pusat seni Bali. Udaranya lebih sejuk daripada di pesisir.",
  ],
  seminyak: [
    "1554445525-07d0b1819efa",
    "Matahari terbenam di Pantai Seminyak",
    "Pantai untuk menikmati matahari terbenam, dengan restoran dan butik di sekitarnya.",
  ],
  kuta: [
    "1491203856790-e013e361c22d",
    "Peselancar membawa papan di Pantai Kuta",
    "Ombak yang ramah untuk belajar selancar, dan dekat dengan bandara.",
  ],
};

/**
 * Kawasan dari villa aktif, dikelompokkan menurut lokasi tanpa ", Bali" (penulisan yang berbeda digabung),
 * diurutkan dari yang villanya paling banyak. Kuncinya nama kawasan huruf kecil.
 */
export function buildAreas(villas: Villa[]): Record<string, Area> {
  const totals = new Map<string, number>();
  for (const villa of villas) {
    if (!villa.location || villa.location.trim() === "") continue;
    totals.set(villa.location, (totals.get(villa.location) ?? 0) + 1);
  }

  const areas: Record<string, Area> = {};
  for (const [location, total] of totals) {
    const name = areaOf(location);
    const key = name.toLowerCase();
    areas[key] ??= { name, locations: [], total: 0, url: "" };
    areas[key].locations.push(location);
    areas[key].total += total;
  }

  const sorted = Object.entries(areas).sort(([, a], [, b]) => b.total - a.total || a.name.localeCompare(b.name));
  for (const [, area] of sorted) {
    // Satu lokasi: tautan ke filter lokasinya. Beberapa penulisan (atau ada spasi di tepinya, yang
    // dibuang oleh filter di /villas): lewat pencarian nama kawasan.
    const single = area.locations.length === 1 && area.locations[0] === area.locations[0].trim();
    area.url = single
      ? `/villas?${new URLSearchParams({ lokasi: area.locations[0] })}`
      : `/villas?${new URLSearchParams({ search: area.name })}`;
  }
  return Object.fromEntries(sorted);
}

/** Ikon (file di public/image) untuk teks fasilitas, atau null */
export function amenityIcon(amenity: string): string | null {
  const map: [string, RegExp][] = [
    ["wifi", /wi-?fi|internet/i],
    ["air-conditioner", /\bac\b|air\s*con|pendingin/i],
    ["swimming-pool", /kolam|pool|swim|renang/i],
    ["kitchen-table", /dapur|kitchen/i],
    ["restaurant", /restor|restaurant|sarapan|breakfast|makan|chef|bbq|dining/i],
    ["yoga", /yoga|spa\b|massage|pijat|meditasi/i],
    ["bath", /bath|mandi|jacuzzi|tub|shower/i],
    ["bedroom", /bedroom|kamar|bed\b|kasur/i],
    ["service", /service|layanan|cleaning|laundry|butler|concierge|pelayan|staf|staff/i],
    ["computer", /\btv\b|televisi|komputer|workspace|kerja/i],
  ];
  return map.find(([, pattern]) => pattern.test(amenity))?.[0] ?? null;
}

/** Peraturan villa sebagai daftar (kolom rules: satu peraturan per baris) */
export function rulesList(rules: string | null): string[] {
  return (rules ?? "")
    .split(/[\r\n]+/)
    .map((rule) => rule.trim())
    .filter(Boolean);
}
