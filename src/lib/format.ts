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

// Tanggal menginap tersimpan sebagai YYYY-MM-DD (tanpa jam), jadi diformat apa adanya dalam UTC
const stayDate = {
  short: new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "short", year: "numeric", timeZone: "UTC" }),
  long: new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "long", year: "numeric", timeZone: "UTC" }),
  weekday: new Intl.DateTimeFormat("id-ID", { weekday: "long", timeZone: "UTC" }),
};

/** Tanggal menginap: short "05 Des 2026", long "05 Desember 2026", weekday "Sabtu" */
export function formatStayDate(date: string, style: keyof typeof stayDate = "short"): string {
  return stayDate[style].format(new Date(`${date}T00:00:00Z`)).replace(/\./g, "");
}

const dateTime = new Intl.DateTimeFormat("id-ID", {
  day: "2-digit",
  month: "short",
  year: "numeric",
  hour: "2-digit",
  minute: "2-digit",
  hour12: false,
  timeZone: "Asia/Makassar",
});

/** Waktu dalam jam Bali, mis. "02 Des 2026, 14.05" */
export function formatDateTime(iso: string): string {
  const parts = Object.fromEntries(dateTime.formatToParts(new Date(iso)).map((part) => [part.type, part.value]));
  return `${parts.day} ${String(parts.month).replace(/\./g, "")} ${parts.year}, ${parts.hour}.${parts.minute}`;
}
