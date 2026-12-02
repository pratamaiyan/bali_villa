import "server-only";
import { createHmac, timingSafeEqual } from "node:crypto";
import { cookies } from "next/headers";

// Tamu tidak punya akun: sebuah pesanan hanya boleh dibuka oleh browser yang baru membuatnya, atau yang
// sudah memasukkan email + kode di Cek Pesanan (pengganti EnsureBookingAccess di Laravel). Daftar kode yang
// boleh dibuka disimpan di cookie httpOnly yang ditandatangani HMAC, jadi isinya tidak bisa dipalsukan.

const COOKIE = "bv_pesanan";
const MAX_CODES = 20;
const MAX_AGE = 60 * 60 * 24 * 30; // 30 hari

function secret(): string {
  const value = process.env.BOOKING_COOKIE_SECRET;
  if (!value || value.length < 32) throw new Error("BOOKING_COOKIE_SECRET harus diisi, minimal 32 karakter (lihat .env.example).");
  return value;
}

function sign(payload: string): string {
  return createHmac("sha256", secret()).update(payload).digest("base64url");
}

function read(raw: string | undefined): string[] {
  if (!raw) return [];
  const [payload, signature] = raw.split(".");
  if (!payload || !signature) return [];
  const expected = Buffer.from(sign(payload));
  const given = Buffer.from(signature);
  if (expected.length !== given.length || !timingSafeEqual(expected, given)) return [];
  try {
    const codes = JSON.parse(Buffer.from(payload, "base64url").toString("utf8"));
    return Array.isArray(codes) ? codes.filter((code): code is string => typeof code === "string") : [];
  } catch {
    return [];
  }
}

/** Apakah browser ini boleh membuka pesanan dengan kode tersebut */
export async function canOpenBooking(code: string): Promise<boolean> {
  return read((await cookies()).get(COOKIE)?.value).includes(code);
}

/** Izinkan browser ini membuka pesanan tersebut. Hanya bisa dipanggil dari Server Action. */
export async function grantBookingAccess(code: string): Promise<void> {
  const store = await cookies();
  const codes = [code, ...read(store.get(COOKIE)?.value).filter((existing) => existing !== code)].slice(0, MAX_CODES);
  const payload = Buffer.from(JSON.stringify(codes)).toString("base64url");
  store.set(COOKIE, `${payload}.${sign(payload)}`, {
    httpOnly: true,
    sameSite: "lax",
    secure: process.env.NODE_ENV === "production",
    path: "/",
    maxAge: MAX_AGE,
  });
}
