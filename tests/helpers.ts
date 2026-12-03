import type { Villa } from "@/lib/types";

/** Villa contoh; isi yang relevan saja lewat argumen */
export function villa(overrides: Partial<Villa> & { id: number }): Villa {
  return {
    name: `Villa ${overrides.id}`,
    location: "Ubud, Bali",
    description: "",
    pricePerNight: 750_000,
    bedrooms: 2,
    bathrooms: 1,
    capacity: 4,
    amenities: [],
    rules: null,
    cancellationPolicy: null,
    imageUrl: null,
    rating: 0,
    reviewCount: 0,
    createdAt: `2026-01-${String(overrides.id).padStart(2, "0")}T00:00:00Z`,
    ...overrides,
  };
}
