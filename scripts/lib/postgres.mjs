// Koneksi ke Postgres Supabase untuk skrip (bukan untuk aplikasi), memakai DATABASE_URL dari .env.local.
import pg from 'pg';

export function loadEnv() {
    try {
        process.loadEnvFile(new URL('../../.env.local', import.meta.url));
    } catch (error) {
        if (error.code !== 'ENOENT') throw error;
    }
}

export async function connectPostgres() {
    loadEnv();
    const url = process.env.DATABASE_URL;
    if (!url) {
        throw new Error('DATABASE_URL kosong. Isi di .env.local (Supabase: Connect -> Connection String -> Session pooler).');
    }
    if (url.includes('[YOUR-PASSWORD]')) {
        throw new Error('DATABASE_URL masih berisi [YOUR-PASSWORD]; ganti dengan password database Supabase.');
    }
    const client = new pg.Client({
        connectionString: url,
        // Koneksi terenkripsi; sertifikat pooler Supabase tidak diverifikasi terhadap CA lokal
        ssl: { rejectUnauthorized: false },
    });
    await client.connect();
    return client;
}
