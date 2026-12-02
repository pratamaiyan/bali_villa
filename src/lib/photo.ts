// Foto villa berukuran pas. image_url berisi URL apa pun yang ditempel admin, dan foto asli Pexels bisa
// sebesar 8000px / 9 MB; men-decode foto sebesar itu membuat halaman tersendat. Unsplash dan Pexels
// mengecilkan foto lewat parameter URL, jadi untuk keduanya diminta selebar yang dibutuhkan.
// URL dari situs lain dikembalikan apa adanya (port dari Villa::photoUrl() di Laravel).

const RESIZABLE_HOSTS = ["images.unsplash.com", "images.pexels.com"];

function parse(url: string | null | undefined): URL | null {
  const trimmed = (url ?? "").trim();
  if (!trimmed) return null;
  try {
    return new URL(trimmed);
  } catch {
    return null;
  }
}

export function photoUrl(url: string | null | undefined, width: number): string | null {
  const trimmed = (url ?? "").trim();
  if (!trimmed) return null;
  const parsed = parse(trimmed);
  if (!parsed || !RESIZABLE_HOSTS.includes(parsed.hostname.toLowerCase())) return trimmed;

  // Ukuran lama dibuang: hanya lebar baru yang dipakai, perbandingan sisi foto tetap
  for (const key of ["w", "h", "width", "height", "dpr"]) parsed.searchParams.delete(key);
  if (parsed.hostname.toLowerCase() === "images.pexels.com") {
    parsed.searchParams.set("auto", "compress");
    parsed.searchParams.set("cs", "tinysrgb");
  } else {
    parsed.searchParams.set("auto", "format");
    parsed.searchParams.set("q", "70");
  }
  parsed.searchParams.set("w", String(width));
  return parsed.toString();
}

/** Isi srcset, atau undefined bila fotonya dari situs yang tidak bisa mengubah ukuran */
export function photoSrcset(url: string | null | undefined, widths: number[]): string | undefined {
  const parsed = parse(url);
  if (!parsed || !RESIZABLE_HOSTS.includes(parsed.hostname.toLowerCase())) return undefined;
  return widths.map((width) => `${photoUrl(url, width)} ${width}w`).join(", ");
}

/** Foto Unsplash berdasarkan ID (foto dekorasi halaman), mis. unsplash("1555400038-63f5ba517a47", 900, 700) */
export function unsplash(id: string, width: number, height?: number): string {
  return `https://images.unsplash.com/photo-${id}?auto=format&fit=crop&w=${width}&q=60${height ? `&h=${height}` : ""}`;
}
