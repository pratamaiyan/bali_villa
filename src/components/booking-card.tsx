"use client";

import { useActionState, useEffect, useId, useRef, useState, useSyncExternalStore } from "react";
import { createBooking } from "@/app/actions/bookings";
import { FieldError, FormMessage, Spinner, useFocusFirstError } from "@/components/form-bits";
import { animate } from "@/components/motion";
import { rupiah } from "@/lib/format";
import type { FormState } from "@/lib/form";
import { fieldClass, fieldLabelClass } from "@/lib/ui";

const iso = (date: Date) => date.toISOString().slice(0, 10);

// Tanggal hari ini menurut jam pengunjung (bukan UTC, yang di Bali masih "kemarin" sampai pukul 08.00).
// Lewat useSyncExternalStore: saat disusun di server nilainya undefined, di browser langsung tanggal asli.
const noSubscribe = () => () => {};
function localToday() {
  const now = new Date();
  return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, "0")}-${String(now.getDate()).padStart(2, "0")}`;
}

/**
 * Kartu pesan di halaman detail villa: menghitung jumlah malam dan total dari tanggal yang dipilih, lalu
 * mengirim ke Server Action createBooking (nama, harga, dan kapasitas villa dibaca ulang dari database).
 * Kolomnya tidak dikendalikan React: setelah validasi gagal, React mengosongkan form lalu mengisinya lagi
 * dari defaultValue, yang diambil dari isian yang dikirim.
 */
export function BookingCard({ villaId, pricePerNight, capacity }: { villaId: number; pricePerNight: number; capacity: number }) {
  const [state, action, pending] = useActionState<FormState, FormData>(createBooking, {});
  const values = state.values ?? {};
  const errors = state.errors ?? {};
  const [checkIn, setCheckIn] = useState(values.check_in_date ?? "");
  const [checkOut, setCheckOut] = useState(values.check_out_date ?? "");
  const today = useSyncExternalStore(noSubscribe, localToday, () => undefined);
  const total = useRef<HTMLSpanElement>(null);
  const card = useRef<HTMLElement>(null);
  const form = useRef<HTMLFormElement>(null);
  const checkOutInput = useRef<HTMLInputElement>(null);
  useFocusFirstError(form, state);
  // id unik per kartu: Next.js menyimpan halaman villa yang baru ditinggalkan di DOM, dan id ganda membuat
  // label memfokuskan kolom milik halaman yang tersembunyi
  const uid = useId();
  const id = (name: string) => `${uid}-${name}`;
  const invalid = (name: string) => (errors[name] ? { "aria-invalid": true, "aria-describedby": id(`${name}-error`) } : {});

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

        <form ref={form} action={action} className="space-y-4 p-6">
          <input type="hidden" name="villa_id" value={villaId} />
          <FormMessage message={state.message ?? errors.villa_id} />

          <div>
            <label className={fieldLabelClass} htmlFor={id("name")}>
              Nama lengkap
            </label>
            <input
              id={id("name")}
              type="text"
              name="name"
              defaultValue={values.name}
              maxLength={100}
              autoComplete="name"
              placeholder="Nama Anda"
              className={fieldClass}
              required
              {...invalid("name")}
            />
            <FieldError id={id("name-error")} message={errors.name} />
          </div>

          <div>
            <label className={fieldLabelClass} htmlFor={id("email")}>
              Email
            </label>
            <input
              id={id("email")}
              type="email"
              name="email"
              defaultValue={values.email}
              maxLength={150}
              autoComplete="email"
              placeholder="nama@email.com"
              className={fieldClass}
              required
              {...invalid("email")}
            />
            <p className="mt-1 text-xs text-palm-900/50">Tidak perlu akun. Email dipakai untuk mengecek pesanan Anda.</p>
            <FieldError id={id("email-error")} message={errors.email} />
          </div>

          <div className="grid grid-cols-2 gap-3">
            <div>
              <label className={fieldLabelClass} htmlFor={id("check_in_date")}>
                Check-in
              </label>
              <input
                id={id("check_in_date")}
                type="date"
                name="check_in_date"
                min={today}
                defaultValue={values.check_in_date}
                onChange={(event) => {
                  const value = event.target.value;
                  setCheckIn(value);
                  // Check-out yang jadi tidak setelah check-in dikosongkan
                  if (value && checkOutInput.current && checkOutInput.current.value && checkOutInput.current.value <= value) {
                    checkOutInput.current.value = "";
                    setCheckOut("");
                  }
                }}
                className={`${fieldClass} px-3!`}
                required
                {...invalid("check_in_date")}
              />
              <FieldError id={id("check_in_date-error")} message={errors.check_in_date} />
            </div>
            <div>
              <label className={fieldLabelClass} htmlFor={id("check_out_date")}>
                Check-out
              </label>
              <input
                ref={checkOutInput}
                id={id("check_out_date")}
                type="date"
                name="check_out_date"
                min={minCheckOut}
                defaultValue={values.check_out_date}
                onChange={(event) => setCheckOut(event.target.value)}
                className={`${fieldClass} px-3!`}
                required
                {...invalid("check_out_date")}
              />
              <FieldError id={id("check_out_date-error")} message={errors.check_out_date} />
            </div>
          </div>

          <div>
            <label className={fieldLabelClass} htmlFor={id("number_of_guests")}>
              Jumlah tamu
            </label>
            <select
              id={id("number_of_guests")}
              name="number_of_guests"
              defaultValue={values.number_of_guests ?? ""}
              key={values.number_of_guests ?? ""}
              className={fieldClass}
              required
              {...invalid("number_of_guests")}
            >
              <option value="">Pilih jumlah</option>
              {Array.from({ length: Math.max(capacity, 1) }, (_, i) => i + 1).map((count) => (
                <option key={count} value={count}>
                  {count} tamu
                </option>
              ))}
            </select>
            <FieldError id={id("number_of_guests-error")} message={errors.number_of_guests} />
          </div>

          <div>
            <label className={fieldLabelClass} htmlFor={id("special_requests")}>
              Permintaan khusus <span className="font-normal text-palm-900/45">(opsional)</span>
            </label>
            <textarea
              id={id("special_requests")}
              name="special_requests"
              defaultValue={values.special_requests}
              rows={2}
              maxLength={1000}
              className={fieldClass}
              placeholder="Contoh: butuh baby crib, late check-in..."
              {...invalid("special_requests")}
            />
            <FieldError id={id("special_requests-error")} message={errors.special_requests} />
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
            disabled={pending}
            className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-palm-950 py-4 text-sm font-semibold text-sand-50 transition hover:bg-black focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60"
          >
            {pending && <Spinner />}
            {pending ? "Memproses..." : "Pesan sekarang"}
          </button>
          <p className="text-center text-xs text-palm-900/50">Setelah memesan, Anda mendapat kode untuk melihat atau membatalkan pesanan.</p>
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
