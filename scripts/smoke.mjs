// Pemeriksaan cepat situs yang sedang berjalan, mis. setelah deploy. Hanya membaca, tidak mengubah data.
//   npm run smoke -- https://nama-situs.vercel.app
// Bila .env.local ada, juga memastikan publishable key tidak bisa membaca data pesanan.
const base = (process.argv[2] ?? "http://localhost:3000").replace(/\/+$/, "");
try {
  process.loadEnvFile(".env.local");
} catch {
  // tanpa .env.local pemeriksaan database dilewati
}

let failed = 0;
function check(ok, label) {
  if (!ok) failed++;
  console.log(`${ok ? "  ok   " : "  GAGAL"} ${label}`);
}
const get = async (path) => {
  const response = await fetch(base + path, { redirect: "manual" });
  return { status: response.status, location: response.headers.get("location") ?? "", html: (await response.text()).replaceAll("<!-- -->", "") };
};

console.log(base);
let villaPath;
for (const [path, text] of [["/", "Bali Villa"], ["/villas", "Semua villa"], ["/about", "Bali Villa"], ["/contact", "Hubungi Kami"], ["/cek-pesanan", "Cek pesanan"]]) {
  const page = await get(path);
  check(page.status === 200 && page.html.includes(text), `${path} -> ${page.status}`);
  if (path === "/villas") villaPath = page.html.match(/href="(\/villa\/\d+)"/)?.[1];
}
if (villaPath) {
  const page = await get(villaPath);
  check(page.status === 200 && page.html.includes("Rp "), `${villaPath} -> ${page.status}, memuat harga`);
} else check(false, "tidak ada tautan villa di /villas");

const missing = await get("/villa/999999999");
check(missing.html.includes("Halaman tidak ditemukan"), "villa yang tidak ada -> halaman tidak ditemukan");

const admin = await get("/admin/dashboard");
check(admin.status === 307 && admin.location.endsWith("/admin/login"), `admin tanpa sesi -> ${admin.status} ${admin.location}`);
const login = await get("/admin/login");
check(login.status === 200 && login.html.includes("Masuk Admin"), `/admin/login -> ${login.status}`);

const { NEXT_PUBLIC_SUPABASE_URL: url, NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY: key } = process.env;
if (url && key) {
  for (const table of ["bookings", "contact_messages", "profiles"]) {
    const response = await fetch(`${url}/rest/v1/${table}?select=*&limit=1`, { headers: { apikey: key } });
    check(response.status === 401 || response.status === 403 || response.status === 404, `publishable key tidak bisa membaca ${table} -> ${response.status}`);
  }
} else console.log("  (pemeriksaan database dilewati: .env.local tidak ada)");

console.log(failed ? `\n${failed} pemeriksaan gagal` : "\nSemua pemeriksaan lulus");
process.exitCode = failed ? 1 : 0;
