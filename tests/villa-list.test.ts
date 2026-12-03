import assert from "node:assert/strict";
import { test } from "node:test";
import { listVillas, NO_FILTERS, parseFilters, parsePage, PER_PAGE, villasUrl } from "@/lib/villa-list";
import { villa } from "./helpers";

const all = [
  villa({ id: 1, location: "Ubud, Bali", pricePerNight: 400_000, rating: 4.8, reviewCount: 3 }),
  villa({ id: 2, location: "Kuta, Bali", pricePerNight: 500_000, rating: 3.0, reviewCount: 1 }),
  villa({ id: 3, location: "Ubud, Bali", pricePerNight: 2_000_000, name: "Villa Sawah" }),
];
const ids = (filters: Partial<typeof NO_FILTERS>) => listVillas(all, { ...NO_FILTERS, ...filters }, 1).villas.map((item) => item.id);

test("nilai filter yang tidak dikenal diabaikan", () => {
  assert.deepEqual(parseFilters({ harga: "asal", rating: "9", urutkan: "x", search: ["a", "b"], lokasi: " Ubud " }), { ...NO_FILTERS, lokasi: "Ubud" });
  assert.equal(parsePage({ page: "-1" }), 1);
  assert.equal(parsePage({ page: "3" }), 3);
});

test("filter harga memakai batas bawah termasuk, batas atas tidak", () => {
  assert.deepEqual(ids({ harga: "0-500" }), [1]);
  assert.deepEqual(ids({ harga: "500-1000" }), [2]);
  assert.deepEqual(ids({ harga: "2000+" }), [3]);
});

test("urutan, pencarian, dan rating", () => {
  assert.deepEqual(ids({}), [3, 2, 1]); // terbaru dulu
  assert.deepEqual(ids({ urutkan: "price_asc" }), [1, 2, 3]);
  assert.deepEqual(ids({ urutkan: "rating" }), [1, 2, 3]);
  assert.deepEqual(ids({ search: "sawah" }), [3]);
  assert.deepEqual(ids({ rating: "4" }), [1]);
});

test("jumlah per lokasi mengikuti filter lain, bukan filter lokasi", () => {
  const result = listVillas(all, { ...NO_FILTERS, lokasi: "Kuta, Bali", harga: "0-500" }, 1);
  assert.deepEqual(result.locationCounts, [["Kuta, Bali", 0], ["Ubud, Bali", 1]]);
  assert.equal(result.total, 0);
});

test("halaman dan URL", () => {
  const many = Array.from({ length: PER_PAGE + 1 }, (_, i) => villa({ id: i + 1 }));
  const second = listVillas(many, NO_FILTERS, 2);
  assert.deepEqual([second.lastPage, second.firstItem, second.lastItem, second.villas.length], [2, PER_PAGE + 1, PER_PAGE + 1, 1]);
  assert.equal(villasUrl({ ...NO_FILTERS, page: 1 }), "/villas");
  assert.equal(villasUrl({ lokasi: "Ubud, Bali", page: 2 }), "/villas?lokasi=Ubud%2C+Bali&page=2");
});
