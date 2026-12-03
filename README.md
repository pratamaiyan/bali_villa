# Bali Villa (Next.js + Supabase)

Situs sewa villa privat di Bali, versi Next.js + Supabase untuk dideploy di Vercel. Versi sebelumnya
(Laravel) ada di repository yang sama, [pratamaiyan/bali_villa](https://github.com/pratamaiyan/bali_villa),
branch `main`; versi ini ada di branch `nextjs`. Migrasinya dikerjakan
bertahap, dan situs Laravel tetap dipakai sampai versi ini selesai.

## Menjalankan di komputer

1. Node.js 22.13 atau lebih baru (Next.js 16 butuh minimal 20.9).
2. `npm install`
3. Salin `.env.example` menjadi `.env.local`, lalu isi nilainya dari dashboard Supabase. `BOOKING_COOKIE_SECRET`
   diisi teks acak (perintah pembuatnya ada di `.env.example`).
4. Terapkan skema database ke Supabase:
   ```bash
   npm run db:migrate              # lihat migrasi yang belum dijalankan
   npm run db:migrate -- --apply   # jalankan
   ```
5. Pindahkan data dari MySQL Laravel (sekali saja):
   ```bash
   npm run data:migrate             # simulasi: apa yang akan dipindahkan dan masalah datanya
   npm run data:migrate -- --apply  # pindahkan
   ```
6. Buat akun admin (nama dan password ditanyakan di terminal):
   ```bash
   npm run admin:create -- email@contoh.com
   ```
7. `npm run dev`, lalu buka http://localhost:3000. Area admin ada di http://localhost:3000/admin

Di dashboard Supabase, matikan pendaftaran umum (Authentication → Sign In / Providers → "Allow new users to
sign up"): akun admin hanya dibuat lewat skrip di atas.

Email "pesanan disetujui" butuh `RESEND_API_KEY` (lihat `.env.example`). Tanpa kunci itu status pesanan tetap
tersimpan, hanya emailnya tidak dikirim.

## Memeriksa kode

```bash
npm run lint
npm run typecheck
npm test                                # logika murni; tidak menyentuh database atau mengirim email
npm run smoke -- http://localhost:3000  # situs yang sedang berjalan (hanya membaca)
```

## Deploy ke Vercel

1. Kode ada di branch `nextjs` (`git push` dari folder ini). Branch `main` di repository itu berisi Laravel, jadi
   sebelum mengimpor ke Vercel jadikan `nextjs` branch utama: GitHub → Settings → General → Default branch.
2. Di [vercel.com](https://vercel.com): **Add New → Project**, pilih `bali_villa`. Preset-nya Next.js; pengaturan
   build tidak perlu diubah. Production branch harus `nextjs` (Settings → Environments → Production).
3. Sebelum menekan Deploy, isi **Environment Variables** (build membaca database, jadi harus sudah terisi):

   | Nama | Isi |
   | --- | --- |
   | `NEXT_PUBLIC_SUPABASE_URL` | sama dengan `.env.local` |
   | `NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY` | sama dengan `.env.local` |
   | `SUPABASE_SECRET_KEY` | sama dengan `.env.local` |
   | `BOOKING_COOKIE_SECRET` | teks acak **baru** (perintah pembuatnya ada di `.env.example`) |
   | `RESEND_API_KEY`, `MAIL_FROM` | opsional, untuk email konfirmasi |
   | `SITE_URL` | opsional, bila memakai domain sendiri |

   `DATABASE_URL` dan `MYSQL_URL` hanya untuk skrip lokal; jangan diisi di Vercel.
4. Deploy, lalu periksa: `npm run smoke -- https://nama-situs.vercel.app`.

Fungsi server dijalankan di Singapura (`vercel.json`), satu wilayah dengan database. Skema database tidak
dijalankan otomatis saat deploy: setelah menambah file di `supabase/migrations/`, jalankan
`npm run db:migrate -- --apply` sebelum push.

## Struktur

- `supabase/migrations/`: skema database (SQL), dijalankan berurutan oleh `npm run db:migrate`
- `scripts/`: skrip skema dan pemindahan data; memakai `DATABASE_URL`, bukan bagian dari aplikasi
- `src/lib/supabase/admin.ts`: klien Supabase khusus server

## Keamanan data

Aplikasi mengakses database hanya dari server, dengan `SUPABASE_SECRET_KEY`. Semua tabel memakai RLS
tanpa policy dan tidak memberi izin ke role `anon`/`authenticated`, jadi publishable key yang terlihat di
browser tidak bisa membaca data pesanan tamu. `SUPABASE_SECRET_KEY` dan `DATABASE_URL` tidak boleh
di-commit atau dipakai di komponen klien.

## Tahapan migrasi

- [x] Tahap 1: proyek Next.js, skema Supabase, skrip pemindahan data
- [x] Tahap 2: halaman tamu (beranda, daftar dan detail villa, tentang, kontak)
- [x] Tahap 3: pesan villa, Cek Pesanan, batal, ulasan, form kontak (dengan pembatas kiriman)
- [x] Tahap 4: admin (login, villa, pesanan + email konfirmasi, pesan, laporan)
- [x] Tahap 5a: transisi halaman, tes, persiapan deploy
- [ ] Tahap 5b: deploy ke Vercel (kode sudah di GitHub)
