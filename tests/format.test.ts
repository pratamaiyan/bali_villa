import assert from "node:assert/strict";
import { test } from "node:test";
import { areaOf, areaPhrase, compactPrice, formatDate, formatDateTime, formatStayDate, rupiah } from "@/lib/format";

test("rupiah memakai pemisah ribuan Indonesia", () => {
  assert.equal(rupiah(850_000), "Rp 850.000");
  assert.equal(rupiah(1_250_000.4), "Rp 1.250.000");
});

test("harga ringkas hanya dipakai bila nilainya tetap persis", () => {
  assert.deepEqual(compactPrice(850_000), { value: "850", unit: "rb" });
  assert.deepEqual(compactPrice(1_250_000), { value: "1,25", unit: "jt" });
  assert.deepEqual(compactPrice(2_000_000), { value: "2", unit: "jt" });
  assert.equal(compactPrice(1_255_000), null);
  assert.equal(compactPrice(850_500), null);
});

test("nama kawasan dan kalimatnya", () => {
  assert.equal(areaOf("Ubud, Bali"), "Ubud");
  assert.equal(areaOf("Bali"), "Bali");
  assert.equal(areaPhrase([]), "Bali");
  assert.equal(areaPhrase(["Ubud", "Kuta"]), "Kuta dan Ubud");
  assert.equal(areaPhrase(["Ubud", "Seminyak", "Kuta"]), "Kuta, Seminyak, dan Ubud");
  assert.equal(areaPhrase(["a", "b", "c", "d"]), "4 kawasan di Bali");
});

test("tanggal menginap tidak bergeser, waktu lain ditampilkan dalam jam Bali", () => {
  assert.equal(formatStayDate("2027-01-05", "long"), "05 Januari 2027");
  assert.equal(formatStayDate("2027-01-05", "weekday"), "Selasa");
  // 20.30 UTC sudah hari berikutnya di Bali (UTC+8)
  assert.equal(formatDate("2026-12-01T20:30:00Z"), "02 Des 2026");
  assert.equal(formatDateTime("2026-12-01T20:30:00Z"), "02 Des 2026, 04.30");
});
