// Terapkan file SQL di supabase/migrations/ ke database Supabase, berurutan menurut nama file.
// File yang sudah pernah dijalankan dicatat di app_private.schema_migrations dan dilewati.
// Pemakaian: npm run db:migrate            (tampilkan yang belum dijalankan)
//            npm run db:migrate -- --apply (jalankan)
import { readdir, readFile } from 'node:fs/promises';
import { connectPostgres } from './lib/postgres.mjs';

const apply = process.argv.includes('--apply');
const dir = new URL('../supabase/migrations/', import.meta.url);
const files = (await readdir(dir)).filter((f) => f.endsWith('.sql')).sort();

const db = await connectPostgres();
try {
    await db.query('create schema if not exists app_private');
    await db.query(`create table if not exists app_private.schema_migrations (
        name text primary key,
        applied_at timestamptz not null default now()
    )`);
    const done = new Set((await db.query('select name from app_private.schema_migrations')).rows.map((r) => r.name));
    const pending = files.filter((f) => !done.has(f));

    if (pending.length === 0) {
        console.log('Semua migrasi sudah dijalankan.');
    }
    for (const file of pending) {
        if (!apply) {
            console.log(`belum dijalankan: ${file}`);
            continue;
        }
        const sql = await readFile(new URL(file, dir), 'utf8');
        // Satu file satu transaksi: gagal di tengah berarti tidak ada yang berubah
        await db.query('begin');
        try {
            await db.query(sql);
            await db.query('insert into app_private.schema_migrations (name) values ($1)', [file]);
            await db.query('commit');
            console.log(`dijalankan: ${file}`);
        } catch (error) {
            await db.query('rollback');
            throw new Error(`${file}: ${error.message}`);
        }
    }
    if (!apply && pending.length) {
        console.log('\nTambahkan --apply untuk menjalankannya.');
    }
} finally {
    await db.end();
}
