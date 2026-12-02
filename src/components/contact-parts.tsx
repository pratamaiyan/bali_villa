"use client";

import { useEffect, useRef, useState, useSyncExternalStore } from "react";

// ---------- Jam kantor ----------

export type HourRow = { label: string; days: number[]; hours: [string, string] | null };

const clock = (time: string) => time.replace(":", ".");

/** Hari ini di Bali (WITA, Asia/Makassar) sebagai hari ISO: 1 = Senin ... 7 = Minggu */
function baliWeekday(): number {
  const name = new Intl.DateTimeFormat("en-US", { weekday: "short", timeZone: "Asia/Makassar" }).format(new Date());
  return ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"].indexOf(name) + 1;
}

const noSubscribe = () => () => {};

/**
 * Jam kantor; baris hari ini ditandai menurut jam Bali, bukan zona waktu pengunjung atau server.
 * Hari ini dibaca di browser (useSyncExternalStore: null saat disusun di server), jadi halamannya
 * tetap bisa disusun statis.
 */
export function OfficeHours({ rows }: { rows: HourRow[] }) {
  const today = useSyncExternalStore(noSubscribe, baliWeekday, () => null);

  return (
    <dl className="mt-8 space-y-2">
      {rows.map(({ label, days, hours }) => {
        const isToday = today !== null && days.includes(today);
        return (
          <div key={label} className={`flex items-center justify-between gap-4 rounded-2xl px-5 py-3.5 text-sm ${isToday ? "bg-sand-50 text-palm-950" : "bg-white/[0.06]"}`} data-reveal="">
            <dt className="flex flex-wrap items-center gap-x-3 gap-y-1 font-semibold">
              {label}
              {isToday && <span className="rounded-full bg-clay-100 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-clay-700">Hari ini</span>}
            </dt>
            <dd className={`whitespace-nowrap ${isToday ? "font-semibold" : "text-sand-100/65"}`}>{hours ? `${clock(hours[0])} – ${clock(hours[1])}` : "Tutup"}</dd>
          </div>
        );
      })}
      <div className="flex items-center justify-between gap-4 rounded-2xl border border-white/10 px-5 py-3.5 text-sm" data-reveal="">
        <dt className="font-semibold">Tamu yang sedang menginap</dt>
        <dd className="whitespace-nowrap text-sand-100/65">24 jam</dd>
      </div>
    </dl>
  );
}

// ---------- Form kontak ----------

const input =
  "w-full rounded-xl border border-palm-900/15 bg-white px-4 py-3 text-sm text-palm-950 placeholder:text-palm-900/35 transition focus:border-palm-700 focus:outline-hidden focus:ring-4 focus:ring-palm-500/10";
const fieldLabel = "mb-1.5 block text-xs font-semibold text-palm-950";
const required = (
  <span className="text-clay-600" aria-hidden="true">
    *
  </span>
);

/**
 * Form kontak: pilihan topik mengganti contoh isi pesan. ?subjek=<kunci> memilihkan topiknya.
 * TODO tahap 3: kirim ke Server Action (simpan ke contact_messages) dan tampilkan konfirmasi.
 */
export function ContactForm({ subjects, hints, preset }: { subjects: [string, string][]; hints: Record<string, string>; preset: string }) {
  const [subject, setSubject] = useState(preset);

  return (
    <form onSubmit={(event) => event.preventDefault()} data-reveal="" aria-describedby="kontak-catatan">
      <fieldset>
        <legend className={`${fieldLabel} mb-2.5`}>Tentang apa pesan Anda? {required}</legend>
        <div className="flex flex-wrap gap-2">
          {subjects.map(([key, label]) => (
            // Radio transparan menutupi pilihannya, jadi klik, fokus keyboard, dan pesan "wajib dipilih" dari browser tetap di tempatnya
            <label key={key} className="relative">
              <input
                type="radio"
                name="subject"
                value={key}
                checked={subject === key}
                onChange={() => setSubject(key)}
                required
                className="peer absolute inset-0 h-full w-full cursor-pointer appearance-none rounded-full opacity-0"
              />
              <span className="inline-flex items-center rounded-full border border-palm-900/15 bg-white px-4 py-2 text-[13px] font-medium text-palm-900/80 transition peer-checked:border-palm-950 peer-checked:bg-palm-950 peer-checked:text-white peer-hover:border-palm-900/40 peer-focus-visible:ring-2 peer-focus-visible:ring-palm-500 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-sand-100">
                {label}
              </span>
            </label>
          ))}
        </div>
      </fieldset>

      <div className="mt-6">
        <label className={fieldLabel} htmlFor="c-message">
          Pesan {required}
        </label>
        <textarea id="c-message" name="message" rows={6} minLength={10} maxLength={3000} required className={input} placeholder={hints[subject] ?? hints[""]} />
      </div>

      <div className="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
          <label className={fieldLabel} htmlFor="c-name">
            Nama {required}
          </label>
          <input id="c-name" name="name" type="text" maxLength={100} autoComplete="name" required className={input} placeholder="Nama lengkap" />
        </div>
        <div>
          <label className={fieldLabel} htmlFor="c-email">
            Email {required}
          </label>
          <input id="c-email" name="email" type="email" maxLength={150} autoComplete="email" required className={input} placeholder="nama@email.com" />
        </div>
        <div>
          <label className={fieldLabel} htmlFor="c-phone">
            WhatsApp / telepon <span className="font-normal text-palm-900/50">(opsional)</span>
          </label>
          <input id="c-phone" name="phone" type="tel" maxLength={30} autoComplete="tel" className={input} placeholder="+62 812-…" />
        </div>
      </div>

      <div className="mt-8 flex flex-col gap-4 border-t border-palm-900/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
        <p id="kontak-catatan" className="text-xs leading-relaxed text-palm-900/55 sm:max-w-xs">
          Data ini hanya kami pakai untuk membalas pesan Anda. Pengiriman dari versi baru ini belum aktif.
        </p>
        <button
          type="submit"
          disabled
          className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-palm-950 px-8 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black disabled:opacity-60 sm:w-auto"
        >
          Kirim pesan
          <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path strokeLinecap="round" strokeLinejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
          </svg>
        </button>
      </div>
    </form>
  );
}

// ---------- Peta ----------

/** Peta OpenStreetMap yang baru dimuat saat hampir terlihat, agar tidak menahan halaman */
export function MapEmbed({ src, title, className }: { src: string; title: string; className: string }) {
  const box = useRef<HTMLDivElement>(null);
  const [visible, setVisible] = useState(false);

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
          observer.disconnect();
          setVisible(true);
        }
      },
      { rootMargin: "400px 0px" },
    );
    observer.observe(box.current!);
    return () => observer.disconnect();
  }, []);

  return (
    <div ref={box} className={className}>
      {visible ? <iframe src={src} title={title} className="block h-full w-full" /> : null}
      <noscript>
        <iframe src={src} title={title} className="block h-full w-full" />
      </noscript>
    </div>
  );
}
