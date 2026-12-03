import assert from "node:assert/strict";
import { readdirSync, readFileSync } from "node:fs";
import { join } from "node:path";
import { test } from "node:test";
import { sessionCookieOptions } from "@/lib/supabase/session";

test("cookie sesi admin selalu httpOnly; tanpa \"Ingat saya\" tidak punya masa berlaku", () => {
  const given = { path: "/", maxAge: 1000, expires: new Date() };
  assert.equal(sessionCookieOptions(given, false).maxAge, 1000);
  const temporary = sessionCookieOptions(given, true);
  assert.equal(temporary.httpOnly, true);
  assert.equal(temporary.maxAge, undefined);
  assert.equal(temporary.expires, undefined);
  // Perintah hapus (maxAge 0) harus tetap sampai
  assert.equal(sessionCookieOptions({ maxAge: 0 }, true).maxAge, 0);
});

test("setiap Server Action admin dan halaman admin memanggil requireAdmin()", () => {
  const actions = readFileSync("src/app/actions/admin.ts", "utf8").split(/^export async function /m).slice(1);
  assert.ok(actions.length >= 8);
  for (const body of actions) {
    const name = body.slice(0, body.indexOf("("));
    assert.match(body.slice(body.indexOf("{\n")), /^\{\n\s+(const \w+ = )?await requireAdmin\(\);/, `${name} harus memeriksa admin lebih dulu`);
  }
  const panel = join("src", "app", "admin", "(panel)");
  const pages = readdirSync(panel, { recursive: true, encoding: "utf8" }).filter((file) => file.endsWith("page.tsx"));
  assert.ok(pages.length >= 9);
  for (const page of pages) assert.match(readFileSync(join(panel, page), "utf8"), /await requireAdmin\(\);/, page);
});
