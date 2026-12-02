// Pindahkan data dari database MySQL Laravel lama ke Supabase.
//
// MySQL hanya dibaca (sesi read-only). Tanpa --apply skrip hanya menampilkan apa yang akan dipindahkan
// dan masalah data yang ditemukan. ID villa dan pesanan dipertahankan, jadi tautan /villa/{id} dan kode
// pesanan tamu tetap berlaku.
//
// Pemakaian: npm run data:migrate                       (simulasi)
//            npm run data:migrate -- --apply            (pindahkan; tabel tujuan harus kosong)
//            npm run data:migrate -- --apply --replace  (kosongkan tabel tujuan dulu, lalu pindahkan)
//
// Akun pengguna tidak dipindahkan: tamu tidak punya akun, akun "customer" adalah sisa lama, dan admin
// dibuat ulang di Supabase Auth.
import { readFileSync } from 'node:fs';
import { randomInt } from 'node:crypto';
import mysql from 'mysql2/promise';
import { connectPostgres, loadEnv } from './lib/postgres.mjs';

const apply = process.argv.includes('--apply');
const replace = process.argv.includes('--replace');
loadEnv();

// --- Koneksi MySQL: MYSQL_URL, atau DB_* dari .env proyek Laravel ---
function laravelEnv() {
    const path = new URL('../../balivilla/.env', import.meta.url);
    const env = {};
    for (const line of readFileSync(path, 'utf8').split(/\r?\n/)) {
        const match = line.match(/^\s*([A-Z0-9_]+)\s*=\s*(.*)\s*$/);
        if (match) env[match[1]] = match[2].replace(/^(['"])(.*)\1$/, '$2');
    }
    return env;
}
const laravel = process.env.MYSQL_URL ? {} : laravelEnv();
if (!process.env.MYSQL_URL && laravel.DB_CONNECTION !== 'mysql') {
    throw new Error(`.env Laravel memakai DB_CONNECTION=${laravel.DB_CONNECTION}, bukan mysql. Isi MYSQL_URL di .env.local.`);
}
const appTimezone = laravel.APP_TIMEZONE || 'UTC';
const my = await mysql.createConnection(process.env.MYSQL_URL || {
    host: laravel.DB_HOST || '127.0.0.1',
    port: Number(laravel.DB_PORT || 3306),
    user: laravel.DB_USERNAME || 'root',
    password: laravel.DB_PASSWORD || '',
    database: laravel.DB_DATABASE,
});
// Tanggal dibaca sebagai teks apa adanya (tanpa konversi zona waktu oleh driver)
await my.query('SET SESSION TRANSACTION READ ONLY');
const read = async (sql) => (await my.query({ sql, dateStrings: true }))[0];

// --- Penyesuaian data ---
// Waktu Laravel tersimpan tanpa zona waktu (zona APP_TIMEZONE, bawaan UTC)
const timestamp = (value) => (value ? `${value} ${appTimezone}` : null);
const text = (value) => (value === null || value === undefined ? null : String(value).trim() || null);

// Sama dengan Villa::amenityList(): JSON array, teks berkoma/baris, atau JSON yang ter-encode berulang
function amenityList(value) {
    for (let i = 0; i < 3 && typeof value === 'string'; i++) {
        let decoded;
        try { decoded = JSON.parse(value); } catch { break; }
        if (!Array.isArray(decoded) && typeof decoded !== 'string') break;
        value = decoded;
    }
    if (typeof value === 'string') value = value.split(/[\r\n,]+/);
    if (!Array.isArray(value)) return [];
    return value.map((item) => (['string', 'number', 'boolean'].includes(typeof item) ? String(item).trim() : '')).filter(Boolean);
}

// Peraturan: array, JSON array, atau teks per baris -> teks satu peraturan per baris
function rulesText(value) {
    let items = [];
    if (Array.isArray(value)) items = value;
    else if (typeof value === 'string' && value.trim() !== '') {
        try {
            const decoded = JSON.parse(value);
            items = Array.isArray(decoded) ? decoded : value.split(/[\r\n]+/);
        } catch {
            items = value.split(/[\r\n]+/);
        }
    }
    const lines = items.map((item) => String(item).trim()).filter(Boolean);
    return lines.length ? lines.join('\n') : null;
}

const CODE_ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
function newCode(taken) {
    let code;
    do {
        code = 'BV-' + Array.from({ length: 8 }, () => CODE_ALPHABET[randomInt(CODE_ALPHABET.length)]).join('');
    } while (taken.has(code));
    taken.add(code);
    return code;
}

const SUBJECTS = ['booking', 'partnership', 'complaint', 'feedback', 'other'];
const notes = [];
const problems = [];

// --- Baca dan susun ---
const users = new Map((await read('select id, name, email, role from users')).map((u) => [u.id, u]));

const villas = (await read('select * from villas order by id')).map((v) => ({
    id: v.id,
    name: v.name.trim(),
    location: v.location.trim(),
    description: v.description ?? '',
    price_per_night: v.price_per_night,
    bedrooms: v.bedrooms ?? 0,
    bathrooms: v.bathrooms ?? 0,
    capacity: Math.max(1, v.capacity ?? 1),
    amenities: amenityList(v.amenities),
    rules: rulesText(v.rules),
    cancellation_policy: text(v.cancellation_policy),
    image_url: text(v.image_url),
    is_active: Boolean(v.is_active),
    created_at: timestamp(v.created_at),
    updated_at: timestamp(v.updated_at),
}));
// Pesanan lama hanya menyimpan nama villa; cocokkan ke id seperti ReviewController dulu (lewat nama)
const villaByName = new Map(villas.map((v) => [v.name.toLowerCase(), v.id]));

const codes = new Set();
const bookings = [];
for (const b of await read('select * from bookings order by id')) {
    const user = users.get(b.user_id);
    const email = text(b.email) ?? text(user?.email);
    let code = text(b.code)?.toUpperCase();
    if (!code || codes.has(code)) {
        code = newCode(codes);
        notes.push(`pesanan #${b.id}: belum punya kode, dibuatkan ${code}`);
    } else {
        codes.add(code);
    }
    const nights = Math.abs(Number(b.number_of_nights));
    const row = {
        id: b.id,
        code,
        villa_id: villaByName.get(String(b.villa_name).trim().toLowerCase()) ?? null,
        villa_name: b.villa_name,
        villa_location: b.villa_location,
        price_per_night: b.price_per_night,
        name: text(b.name) ?? text(user?.name) ?? 'Tamu',
        email,
        check_in_date: b.check_in_date,
        check_out_date: b.check_out_date,
        number_of_guests: b.number_of_guests,
        number_of_nights: nights,
        total_price: String(Math.abs(Number(b.total_price))),
        status: b.status,
        special_requests: text(b.special_requests),
        created_at: timestamp(b.created_at),
        updated_at: timestamp(b.updated_at),
    };
    if (row.villa_id === null) notes.push(`pesanan #${b.id} (${code}): villa "${b.villa_name}" tidak ditemukan, villa_id dikosongkan`);
    const issues = [];
    if (!email) issues.push('tidak ada email');
    if (!(row.check_out_date > row.check_in_date)) issues.push(`check-out ${row.check_out_date} tidak setelah check-in ${row.check_in_date}`);
    if (!(nights > 0)) issues.push(`jumlah malam ${b.number_of_nights}`);
    if (!(row.number_of_guests > 0)) issues.push(`jumlah tamu ${b.number_of_guests}`);
    if (!['pending', 'confirmed', 'completed', 'cancelled'].includes(row.status)) issues.push(`status "${row.status}"`);
    if (issues.length) problems.push(`pesanan #${b.id} (${code}): ${issues.join(', ')}`);
    else bookings.push(row);
}
const bookingIds = new Set(bookings.map((b) => b.id));

const villaIds = new Set(villas.map((v) => v.id));
const reviewsByBooking = new Map();
for (const r of await read('select * from reviews order by updated_at, id')) {
    if (!villaIds.has(r.villa_id) || !bookingIds.has(r.booking_id)) {
        problems.push(`ulasan #${r.id}: villa #${r.villa_id} atau pesanan #${r.booking_id} tidak ikut dipindahkan`);
        continue;
    }
    const rating = Number(r.rating);
    if (!(rating >= 1 && rating <= 5)) {
        problems.push(`ulasan #${r.id}: rating ${r.rating} di luar 1-5`);
        continue;
    }
    if (reviewsByBooking.has(r.booking_id)) {
        notes.push(`pesanan #${r.booking_id} punya lebih dari satu ulasan; yang terbaru (#${r.id}) dipakai`);
    }
    reviewsByBooking.set(r.booking_id, {
        id: r.id,
        villa_id: r.villa_id,
        booking_id: r.booking_id,
        rating: r.rating,
        comment: text(r.comment),
        created_at: timestamp(r.created_at),
        updated_at: timestamp(r.updated_at),
    });
}
const reviews = [...reviewsByBooking.values()];

// Rating di Supabase dihitung dari ulasan sungguhan. Angka lama yang tidak didukung ulasan akan berubah.
const realCount = new Map();
for (const r of reviews) realCount.set(r.villa_id, (realCount.get(r.villa_id) ?? 0) + 1);
for (const v of await read('select id, name, rating, review_count from villas order by id')) {
    const count = realCount.get(v.id) ?? 0;
    if (Number(v.review_count) !== count) {
        notes.push(`${v.name}: tertulis rating ${Number(v.rating)} dari ${v.review_count} ulasan, tetapi ulasan sungguhannya ${count}; `
            + (count ? 'rating dihitung ulang dari ulasan itu' : 'menjadi "Belum ada ulasan"'));
    }
}

const messages = (await read('select * from contact_messages order by id')).map((m) => {
    let subject = m.subject;
    if (!SUBJECTS.includes(subject)) {
        notes.push(`pesan #${m.id}: subjek "${subject}" diganti "other"`);
        subject = 'other';
    }
    return {
        id: m.id,
        name: m.name,
        email: m.email,
        phone: text(m.phone),
        subject,
        message: m.message,
        is_read: Boolean(m.is_read),
        read_at: timestamp(m.read_at),
        // Dulu id akun Laravel; admin dibuat ulang di Supabase Auth, jadi dikosongkan
        read_by: null,
        created_at: timestamp(m.created_at),
        updated_at: timestamp(m.updated_at),
    };
});
await my.end();

const admins = [...users.values()].filter((u) => u.role === 'admin');
console.log(`Sumber: MySQL ${process.env.MYSQL_URL ? '(MYSQL_URL)' : `database "${laravel.DB_DATABASE}" dari .env Laravel`}, zona waktu ${appTimezone}`);
console.table({
    villas: { dipindahkan: villas.length },
    bookings: { dipindahkan: bookings.length },
    reviews: { dipindahkan: reviews.length },
    contact_messages: { dipindahkan: messages.length },
});
console.log(`Akun admin lama (dibuat ulang nanti di Supabase Auth): ${admins.map((a) => a.email).join(', ') || '-'}`);
console.log(`Akun lain yang tidak dipindahkan: ${users.size - admins.length}`);
if (notes.length) console.log('\nCatatan:\n  ' + notes.join('\n  '));
if (problems.length) console.log('\nMASALAH (baris ini tidak dipindahkan):\n  ' + problems.join('\n  '));

if (!apply) {
    console.log('\nSimulasi saja, belum ada yang ditulis. Tambahkan --apply untuk memindahkan.');
    process.exit(0);
}
if (problems.length && !process.argv.includes('--skip-problems')) {
    console.log('\nDibatalkan karena ada MASALAH. Perbaiki datanya, atau tambahkan --skip-problems untuk melewati baris itu.');
    process.exit(1);
}

// --- Tulis ke Supabase dalam satu transaksi ---
const db = await connectPostgres();
const tables = ['contact_messages', 'reviews', 'bookings', 'villas'];
async function insert(table, rows) {
    for (const row of rows) {
        const columns = Object.keys(row);
        const placeholders = columns.map((_, i) => `$${i + 1}`).join(', ');
        await db.query(`insert into public.${table} (${columns.join(', ')}) overriding system value values (${placeholders})`, columns.map((c) => row[c]));
    }
    // Lanjutkan penomoran id setelah id terbesar yang dipindahkan
    await db.query(`select setval(pg_get_serial_sequence('public.${table}', 'id'), coalesce((select max(id) from public.${table}), 0) + 1, false)`);
}
try {
    await db.query('begin');
    if (replace) {
        await db.query(`truncate ${tables.map((t) => 'public.' + t).join(', ')} restart identity cascade`);
    } else {
        for (const table of tables) {
            const { rows } = await db.query(`select count(*)::int as n from public.${table}`);
            if (rows[0].n > 0) throw new Error(`tabel ${table} sudah berisi ${rows[0].n} baris; pakai --replace untuk mengosongkannya dulu`);
        }
    }
    await insert('villas', villas);
    await insert('bookings', bookings);
    await insert('reviews', reviews);
    await insert('contact_messages', messages);
    // Rating dihitung ulang dari ulasan yang dipindahkan (trigger juga sudah menjalankannya per baris)
    await db.query('select public.refresh_villa_rating(id) from public.villas');
    await db.query('commit');
    console.log('\nSelesai: data sudah dipindahkan ke Supabase.');
} catch (error) {
    await db.query('rollback');
    console.error(`\nDibatalkan, tidak ada yang berubah di Supabase: ${error.message}`);
    process.exitCode = 1;
} finally {
    await db.end();
}
