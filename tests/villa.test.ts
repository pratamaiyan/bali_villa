import assert from "node:assert/strict";
import { existsSync, readdirSync, readFileSync } from "node:fs";
import { join } from "node:path";
import { test } from "node:test";
import { amenityIcon, AREA_INFO, buildAreas, rulesList } from "@/lib/villa";
import { villa } from "./helpers";

test("penulisan lokasi yang berbeda digabung menjadi satu kawasan", () => {
  const areas = buildAreas([villa({ id: 1, location: "Ubud, Bali" }), villa({ id: 2, location: "Ubud" }), villa({ id: 3, location: "Kuta, Bali" })]);
  assert.deepEqual(Object.keys(areas), ["ubud", "kuta"]);
  assert.equal(areas.ubud.total, 2);
  assert.equal(areas.ubud.url, "/villas?search=Ubud");
  assert.equal(areas.kuta.url, "/villas?lokasi=Kuta%2C+Bali");
  assert.ok(Object.keys(AREA_INFO).includes("ubud"));
});

test("peraturan dibaca satu per baris", () => {
  assert.deepEqual(rulesList("Check-in 14:00\r\n\n Dilarang merokok, di kamar "), ["Check-in 14:00", "Dilarang merokok, di kamar"]);
  assert.deepEqual(rulesList(null), []);
});

const hasIcon = (name: string) => existsSync(join("public", "image", `${name}.png`));

test("ikon fasilitas punya file", () => {
  for (const amenity of ["WiFi", "AC", "Kolam renang", "Dapur", "Sarapan", "Spa", "Bathtub", "Kamar tambahan", "Layanan kamar", "TV"]) {
    const icon = amenityIcon(amenity);
    assert.ok(icon && hasIcon(icon), `${amenity} -> ${icon}`);
  }
  assert.equal(amenityIcon("Helipad"), null);
});

test("setiap <Icon name> yang ditulis langsung punya file", () => {
  const files = readdirSync("src", { recursive: true, encoding: "utf8" }).filter((file) => file.endsWith(".tsx"));
  const missing = files.flatMap((file) =>
    [...readFileSync(join("src", file), "utf8").matchAll(/<Icon\s+name="([^"]+)"/g)].filter(([, name]) => !hasIcon(name)).map(([, name]) => `${file}: ${name}`),
  );
  assert.deepEqual(missing, []);
});
