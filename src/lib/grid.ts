// Kelas kolom grid menurut jumlah item. Tailwind hanya membuat kelas yang namanya tertulis utuh di kode,
// jadi kelas seperti `md:grid-cols-${n}` tidak bisa dirangkai saat berjalan.
const MD_COLS = ["", "md:grid-cols-1", "md:grid-cols-2", "md:grid-cols-3", "md:grid-cols-4", "md:grid-cols-5", "md:grid-cols-6"];
const LG_COLS = ["", "lg:grid-cols-1", "lg:grid-cols-2", "lg:grid-cols-3", "lg:grid-cols-4", "lg:grid-cols-5", "lg:grid-cols-6"];

export const mdCols = (count: number) => MD_COLS[Math.min(count, MD_COLS.length - 1)] ?? "";
export const lgCols = (count: number) => LG_COLS[Math.min(count, LG_COLS.length - 1)] ?? "";
