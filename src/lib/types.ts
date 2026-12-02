// Bentuk data yang dipakai halaman (dibaca dari Supabase, lihat lib/data.ts)

export type Villa = {
  id: number;
  name: string;
  location: string;
  description: string;
  pricePerNight: number;
  bedrooms: number;
  bathrooms: number;
  capacity: number;
  amenities: string[];
  /** Satu peraturan per baris */
  rules: string | null;
  cancellationPolicy: string | null;
  imageUrl: string | null;
  /** Rata-rata ulasan (0 bila belum ada), dihitung trigger di database */
  rating: number;
  reviewCount: number;
  createdAt: string;
};

export type Review = {
  id: number;
  villaId: number;
  villaName: string | null;
  /** Nama pemesan, atau "Tamu" */
  reviewer: string;
  rating: number;
  comment: string | null;
  createdAt: string;
};

export type Area = {
  /** Nama kawasan tanpa ", Bali", mis. "Ubud" */
  name: string;
  /** Penulisan lokasi asli yang termasuk kawasan ini */
  locations: string[];
  total: number;
  /** Tautan ke daftar villa yang tersaring ke kawasan ini */
  url: string;
};
