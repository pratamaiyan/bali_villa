// Membuat akun admin (pengganti `php artisan admin:create {email}`):
//   npm run admin:create -- email@contoh.com
// Nama dan password ditanyakan di terminal; password tidak tampil saat diketik. Bila emailnya sudah punya
// akun, password-nya diganti dan akunnya dijadikan admin.
import { createInterface } from "node:readline";
import { Writable } from "node:stream";
import { createClient } from "@supabase/supabase-js";

try {
  process.loadEnvFile(".env.local");
} catch {
  // variabel boleh juga sudah ada di lingkungan
}

function fail(message) {
  console.error(message);
  process.exit(1);
}

const url = process.env.NEXT_PUBLIC_SUPABASE_URL;
const key = process.env.SUPABASE_SECRET_KEY;
if (!url || !key) fail("NEXT_PUBLIC_SUPABASE_URL dan SUPABASE_SECRET_KEY harus diisi di .env.local.");

const email = process.argv[2]?.trim().toLowerCase();
if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) fail("Pemakaian: npm run admin:create -- email@contoh.com");

let muted = false;
const output = new Writable({
  write(chunk, _encoding, done) {
    if (!muted) process.stdout.write(chunk);
    done();
  },
});
const input = createInterface({ input: process.stdin, output, terminal: Boolean(process.stdin.isTTY) });
const lines = input[Symbol.asyncIterator]();

async function ask(question, hidden = false) {
  process.stdout.write(question);
  muted = hidden;
  const { value } = await lines.next();
  muted = false;
  if (hidden) process.stdout.write("\n");
  return value ?? "";
}

const name = (await ask("Nama admin: ")).trim();
if (!name) fail("Nama harus diisi.");
const password = await ask("Password (minimal 8 karakter): ", true);
if (password.length < 8) fail("Password minimal 8 karakter.");
if ((await ask("Ulangi password: ", true)) !== password) fail("Password tidak sama.");
input.close();

const supabase = createClient(url, key, { auth: { persistSession: false, autoRefreshToken: false } });

async function findUser() {
  for (let page = 1; ; page++) {
    const { data, error } = await supabase.auth.admin.listUsers({ page, perPage: 200 });
    if (error) fail(`Gagal membaca akun: ${error.message}`);
    const found = data.users.find((user) => user.email?.toLowerCase() === email);
    if (found || data.users.length < 200) return found;
  }
}

const existing = await findUser();
const { data, error } = existing
  ? await supabase.auth.admin.updateUserById(existing.id, { password, email_confirm: true })
  : await supabase.auth.admin.createUser({ email, password, email_confirm: true });
if (error) fail(`Gagal ${existing ? "memperbarui" : "membuat"} akun: ${error.message}`);

const { error: profileError } = await supabase.from("profiles").upsert({ id: data.user.id, name, role: "admin" });
if (profileError) fail(`Gagal menyimpan profil admin: ${profileError.message}`);

console.log(existing ? `Password diganti, ${email} adalah admin.` : `Akun admin ${email} dibuat.`);
