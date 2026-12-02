// Format tampilan yang sama dengan situs Laravel

const thousands = new Intl.NumberFormat("id-ID", { maximumFractionDigits: 0 });

/** 850000 -> "Rp 850.000" */
export function rupiah(value: number): string {
  return `Rp ${thousands.format(Math.round(value))}`;
}

/**
 * Harga ringkas untuk kolom sempit di HP, hanya bila nilainya tetap persis:
 * 850.000 -> { value: "850", unit: "rb" }, 1.250.000 -> { value: "1,25", unit: "jt" }; selain itu null.
 */
export function compactPrice(value: number): { value: string; unit: "rb" | "jt" } | null {
  if (!Number.isFinite(value) || value % 1000 !== 0) return null;
  if (value < 1_000_000) return { value: String(value / 1000), unit: "rb" };
  if (value % 10_000 !== 0) return null;
  const millions = (value / 1_000_000).toFixed(2).replace(/0+$/, "").replace(/\.$/, "").replace(".", ",");
  return { value: millions, unit: "jt" };
}

/** "Ubud, Bali" -> "Ubud" */
export function areaOf(location: string): string {
  const trimmed = location.trim();
  return trimmed.replace(/,\s*Bali$/i, "") || trimmed;
}

/** ["Kuta", "Seminyak", "Ubud"] -> "Kuta, Seminyak, dan Ubud" (lebih dari tiga: "4 kawasan di Bali") */
export function areaPhrase(names: string[]): string {
  const sorted = [...names].sort((a, b) => a.localeCompare(b, "id", { numeric: true, sensitivity: "base" }));
  if (sorted.length === 0) return "Bali";
  if (sorted.length === 1) return sorted[0];
  if (sorted.length === 2) return `${sorted[0]} dan ${sorted[1]}`;
  if (sorted.length === 3) return `${sorted[0]}, ${sorted[1]}, dan ${sorted[2]}`;
  return `${sorted.length} kawasan di Bali`;
}

const shortDate = new Intl.DateTimeFormat("id-ID", {
  day: "2-digit",
  month: "short",
  year: "numeric",
  timeZone: "Asia/Makassar",
});

/** Tanggal dalam waktu Bali, mis. "29 Nov 2026" */
export function formatDate(iso: string): string {
  return shortDate.format(new Date(iso)).replace(/\./g, "");
}

/** Rating satu angka di belakang koma, mis. 4.7 */
export function formatRating(value: number): string {
  return value.toFixed(1);
}
