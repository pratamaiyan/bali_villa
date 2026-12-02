"use client";

import { useEffect, useId, useRef, useState, useSyncExternalStore } from "react";
import { animate } from "@/components/motion";
import { rupiah } from "@/lib/format";

const field =
  "w-full rounded-xl border border-palm-900/15 bg-white px-4 py-3 text-sm text-palm-950 placeholder:text-palm-900/35 transition focus:border-palm-700 focus:outline-hidden focus:ring-4 focus:ring-palm-500/10";
const fieldLabel = "mb-1.5 block text-xs font-semibold text-palm-950";

const iso = (date: Date) => date.toISOString().slice(0, 10);

// Tanggal hari ini menurut jam pengunjung (bukan UTC, yang di Bali masih "kemarin" sampai pukul 08.00).
// Lewat useSyncExternalStore: saat disusun di server nilainya undefined, di browser langsung tanggal asli.
const noSubscribe = () => () => {};
function localToday() {
  const now = new Date();
  return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, "0")}-${String(now.getDate()).padStart(2, "0")}`;
}

/**
 * Kartu pesan di halaman detail villa: menghitung jumlah malam dan total dari tanggal yang dipilih.
 * TODO tahap 3: kirim ke Server Action yang membuat pesanan dan memberi kode pesanan.
 */
export function BookingCard({ pricePerNight, capacity }: { pricePerNight: number; capacity: number }) {
  const [checkIn, setCheckIn] = useState("");
  const [checkOut, setCheckOut] = useState("");
  const today = useSyncExternalStore(noSubscribe, localToday, () => undefined);
  const total = useRef<HTMLSpanElement>(null);
  const card = useRef<HTMLElement>(null);
  // id unik per kartu: Next.js menyimpan halaman villa yang baru ditinggalkan di DOM, dan id ganda membuat
  // label memfokuskan kolom milik halaman yang tersembunyi
  const uid = useId();
  const id = (name: string) => `${uid}-${name}`;

  const minCheckOut = checkIn ? iso(new Date(new Date(checkIn).getTime() + 86_400_000)) : today;
  const nights = checkIn && checkOut ? Math.max(Math.ceil((new Date(checkOut).getTime() - new Date(checkIn).getTime()) / 86_400_000), 0) : 0;
  const amount = rupiah(nights * pricePerNight);

  // Total berdenyut sekali setiap nilainya berubah
  const shown = useRef(amount);
  useEffect(() => {
    if (shown.current === amount) return;
    shown.current = amount;
    animate(total.current, "bump");
  }, [amount]);

  return (
    <aside ref={card} id="booking" className="scroll-mt-40">
      <div className="sticky top-36 rounded-[24px] border border-sand-200 bg-white shadow-soft" data-reveal="">
        <div className="px-6 pb-2 pt-6">
          <p className="text-xs text-palm-900/55">Harga per malam</p>
          <p className="mt-1 text-3xl font-semibold tracking-tight text-palm-950">{rupiah(pricePerNight)}</p>
        </div>

        <form className="space-y-4 p-6" onSubmit={(event) => event.preventDefault()} aria-describedby={id("catatan")}>
          <div>
            <label className={fieldLabel} htmlFor={id("name")}>
              Nama lengkap
            </label>
            <input id={id("name")} type="text" name="name" maxLength={100} autoComplete="name" placeholder="Nama Anda" className={field} required />
          </div>

          <div>
            <label className={fieldLabel} htmlFor={id("email")}>
              Email
            </label>
            <input id={id("email")} type="email" name="email" maxLength={150} autoComplete="email" placeholder="nama@email.com" className={field} required />
            <p className="mt-1 text-xs text-palm-900/50">Tidak perlu akun. Email dipakai untuk mengecek pesanan Anda.</p>
          </div>

          <div className="grid grid-cols-2 gap-3">
            <div>
              <label className={fieldLabel} htmlFor={id("check_in_date")}>
                Check-in
              </label>
              <input
                id={id("check_in_date")}
                type="date"
                name="check_in_date"
                min={today}
                value={checkIn}
                onChange={(event) => {
                  const value = event.target.value;
                  setCheckIn(value);
                  // Check-out yang jadi tidak setelah check-in dikosongkan
                  if (value && checkOut && checkOut <= value) setCheckOut("");
                }}
                className={`${field} px-3!`}
                required
              />
            </div>
            <div>
              <label className={fieldLabel} htmlFor={id("check_out_date")}>
                Check-out
              </label>
              <input
                id={id("check_out_date")}
                type="date"
                name="check_out_date"
                min={minCheckOut}
                value={checkOut}
                onChange={(event) => setCheckOut(event.target.value)}
                className={`${field} px-3!`}
                required
              />
            </div>
          </div>

          <div>
            <label className={fieldLabel} htmlFor={id("number_of_guests")}>
              Jumlah tamu
            </label>
            <select id={id("number_of_guests")} name="number_of_guests" defaultValue="" className={field} required>
              <option value="">Pilih jumlah</option>
              {Array.from({ length: Math.max(capacity, 1) }, (_, i) => i + 1).map((count) => (
                <option key={count} value={count}>
                  {count} tamu
                </option>
              ))}
            </select>
          </div>

          <div>
            <label className={fieldLabel} htmlFor={id("special_requests")}>
              Permintaan khusus <span className="font-normal text-palm-900/45">(opsional)</span>
            </label>
            <textarea id={id("special_requests")} name="special_requests" rows={2} className={field} placeholder="Contoh: butuh baby crib, late check-in..." />
          </div>

          <div className="space-y-2 rounded-2xl bg-sand-100 p-4 text-sm">
            <div className="flex justify-between gap-3 text-palm-900/75">
              <span>
                {rupiah(pricePerNight)} &times; {nights} malam
              </span>
              <span className="font-semibold text-palm-950">{amount}</span>
            </div>
            <div className="flex justify-between border-t border-sand-300 pt-2 text-base font-bold text-palm-950">
              <span>Total</span>
              <span ref={total} className="origin-right">
                {amount}
              </span>
            </div>
          </div>

          <button
            type="submit"
            disabled
            className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-palm-950 py-4 text-sm font-semibold text-sand-50 transition hover:bg-black focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60"
          >
            Pesan sekarang
          </button>
          <p id={id("catatan")} className="text-center text-xs text-palm-900/50">
            Pemesanan dari versi baru ini belum aktif.
          </p>
        </form>
      </div>
      <BookingBar pricePerNight={pricePerNight} target={card} />
    </aside>
  );
}

/**
 * Bar pesan di HP; turun dari layar selama kartu pesan terlihat, agar tidak menutupi tombolnya.
 * Kartunya diterima lewat ref (bukan getElementById), karena halaman villa lain yang tersembunyi di DOM
 * juga punya #booking.
 */
function BookingBar({ pricePerNight, target }: { pricePerNight: number; target: React.RefObject<HTMLElement | null> }) {
  const bar = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const form = target.current;
    if (!form) return;
    const observer = new IntersectionObserver(
      ([entry]) => {
        bar.current?.toggleAttribute("data-hidden", entry.isIntersecting);
        bar.current?.toggleAttribute("inert", entry.isIntersecting);
      },
      { threshold: 0.15 },
    );
    observer.observe(form);
    return () => observer.disconnect();
  }, [target]);

  return (
    <div
      ref={bar}
      data-slide-up=""
      className="fixed inset-x-0 bottom-0 z-40 border-t border-sand-200 bg-white/95 px-4 py-3 shadow-lift backdrop-blur-sm transition-transform duration-500 ease-[cubic-bezier(.22,1,.36,1)] data-hidden:translate-y-[120%] motion-reduce:transition-none lg:hidden"
    >
      <div className="mx-auto flex max-w-7xl items-center justify-between gap-4">
        <div>
          <p className="text-[11px] text-palm-900/55">Mulai dari</p>
          <p className="text-lg font-semibold leading-tight text-palm-950">
            {rupiah(pricePerNight)}
            <span className="text-xs font-normal text-palm-900/55"> / malam</span>
          </p>
        </div>
        <a
          href="#booking"
          onClick={(event) => {
            event.preventDefault();
            target.current?.scrollIntoView({ behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth", block: "start" });
          }}
          className="inline-flex items-center rounded-full bg-palm-950 px-7 py-3 text-sm font-semibold text-sand-50 transition hover:bg-black"
        >
          Pesan
        </a>
      </div>
    </div>
  );
}
