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
