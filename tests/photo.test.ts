import assert from "node:assert/strict";
import { test } from "node:test";
import { photoSrcset, photoUrl } from "@/lib/photo";

test("foto Pexels dan Unsplash diminta selebar yang dibutuhkan", () => {
  const pexels = photoUrl("https://images.pexels.com/photos/1/a.jpeg?w=8000&h=5000&dpr=2", 800)!;
  assert.equal(pexels, "https://images.pexels.com/photos/1/a.jpeg?auto=compress&cs=tinysrgb&w=800");
  const unsplash = new URL(photoUrl("https://images.unsplash.com/photo-1?ixlib=rb&w=4000", 480)!);
  assert.equal(unsplash.searchParams.get("w"), "480");
  assert.equal(unsplash.searchParams.get("ixlib"), "rb");
});

test("URL dari situs lain tidak diubah", () => {
  assert.equal(photoUrl(" https://contoh.com/foto.jpg ", 800), "https://contoh.com/foto.jpg");
  assert.equal(photoSrcset("https://contoh.com/foto.jpg", [480]), undefined);
  assert.equal(photoUrl("", 800), null);
});

test("srcset memuat setiap lebar", () => {
  assert.match(photoSrcset("https://images.unsplash.com/photo-1", [480, 800])!, /w=480 480w, .*w=800 800w$/);
});
