import assert from "node:assert/strict";
import { mock, test } from "node:test";
import { baliToday, CANCELLABLE, newBookingCode, nightsBetween, normalizeBookingCode } from "@/lib/booking";

test("kode pesanan: BV- dan 8 karakter tanpa 0, O, 1, I", () => {
  const codes = Array.from({ length: 200 }, newBookingCode);
  for (const code of codes) assert.match(code, /^BV-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{8}$/);
  assert.equal(new Set(codes).size, codes.length);
});

test("kode yang diketik tamu dirapikan", () => {
  for (const typed of ["BV-7KQ2M9XD", "bv-7kq2m9xd", " 7kq2 m9xd ", "BV7KQ2M9XD", "7KQ2M9XD"]) {
    assert.equal(normalizeBookingCode(typed), "BV-7KQ2M9XD", typed);
  }
  // Kode yang memang diawali "BV" tidak boleh terpotong
  assert.equal(normalizeBookingCode("BVQ2M9XD"), "BV-BVQ2M9XD");
});

test("jumlah malam, termasuk melewati pergantian bulan", () => {
  assert.equal(nightsBetween("2027-01-30", "2027-02-02"), 3);
});

test("hari ini mengikuti Bali, bukan zona server", () => {
  mock.timers.enable({ apis: ["Date"], now: Date.parse("2026-12-01T17:00:00Z") });
  try {
    assert.equal(baliToday(), "2026-12-02");
  } finally {
    mock.timers.reset();
  }
});

test("hanya pesanan menunggu atau dikonfirmasi yang bisa dibatalkan", () => {
  assert.deepEqual([...CANCELLABLE].sort(), ["confirmed", "pending"]);
});
