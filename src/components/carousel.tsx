"use client";

import { Children, useCallback, useEffect, useRef, useState } from "react";

const chevron = (dir: "left" | "right") => (
  <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
    <path strokeLinecap="round" strokeLinejoin="round" d={dir === "left" ? "M19 12H5m6 6l-6-6 6-6" : "M5 12h14m-6-6l6 6-6 6"} />
  </svg>
);

/**
 * Deretan kartu yang bisa digeser, dengan tombol panah yang menggeser satu kartu dan mati di ujung deretan.
 * Track-nya relative, jadi teks sr-only (position: absolute) di kartu yang tergeser tidak melebarkan halaman,
 * dan scroll-px-* sama dengan padding-nya agar snap dimulai dari kartu pertama.
 */
export function Carousel({ label, prevLabel, nextLabel, children }: { label: string; prevLabel: string; nextLabel: string; children: React.ReactNode }) {
  const track = useRef<HTMLDivElement>(null);
  const [edges, setEdges] = useState({ start: true, end: false });
  const count = Children.count(children);

  const update = useCallback(() => {
    const el = track.current;
    if (!el) return;
    const start = el.scrollLeft <= 4;
    const end = el.scrollLeft + el.clientWidth >= el.scrollWidth - 4;
    setEdges((prev) => (prev.start === start && prev.end === end ? prev : { start, end }));
  }, []);

  useEffect(() => {
    const el = track.current;
    if (!el) return;
    let queued = false;
    const onScroll = () => {
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => {
        queued = false;
        update();
      });
    };
    el.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", update);
    update();
    return () => {
      el.removeEventListener("scroll", onScroll);
      window.removeEventListener("resize", update);
    };
  }, [update]);

  const scroll = (direction: 1 | -1) => {
    const el = track.current;
    if (!el) return;
    const card = el.firstElementChild;
    const step = card ? card.getBoundingClientRect().width + 20 : el.clientWidth;
    const still = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    el.scrollBy({ left: direction * step, behavior: still ? "auto" : "smooth" });
  };

  return (
    <>
      <div
        ref={track}
        className="relative -mx-4 mt-10 flex snap-x snap-mandatory scroll-px-4 gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] motion-safe:scroll-smooth sm:-mx-6 sm:scroll-px-6 sm:px-6 lg:-mx-8 lg:scroll-px-8 lg:px-8 [&::-webkit-scrollbar]:hidden [&>:first-child]:ml-auto [&>:last-child]:mr-auto"
        aria-label={label}
        tabIndex={0}
      >
        {children}
      </div>
      {count > 1 && (
        <div className="mt-6 flex justify-center gap-3">
          <button
            type="button"
            onClick={() => scroll(-1)}
            disabled={edges.start}
            className="flex h-10 w-10 items-center justify-center rounded-full border border-palm-900/20 text-palm-950 transition hover:border-palm-900 disabled:pointer-events-none disabled:opacity-35"
            aria-label={prevLabel}
          >
            {chevron("left")}
          </button>
          <button
            type="button"
            onClick={() => scroll(1)}
            disabled={edges.end}
            className="flex h-10 w-10 items-center justify-center rounded-full bg-palm-950 text-sand-50 transition hover:bg-black disabled:pointer-events-none disabled:opacity-35"
            aria-label={nextLabel}
          >
            {chevron("right")}
          </button>
        </div>
      )}
    </>
  );
}
