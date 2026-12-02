"use client";

import { useEffect, useRef } from "react";

/**
 * Tab bagian di halaman detail villa: kapsul gelap bergeser ke bagian yang sedang dibaca.
 * Bagian aktif adalah yang terakhir melewati garis tepat di bawah tab (scroll-mt-40 pada tiap bagian
 * membuat tab yang diklik berhenti di atas garis ini). Tidak ada yang aktif di luar kolom konten
 * ([data-tab-content]). Posisi diatur lewat style dan atribut, tanpa render ulang React.
 */
export function VillaTabs({ sections }: { sections: [id: string, label: string][] }) {
  const bar = useRef<HTMLDivElement>(null);
  const indicator = useRef<HTMLSpanElement>(null);

  useEffect(() => {
    const barEl = bar.current!;
    const indicatorEl = indicator.current!;
    // Next.js menyimpan halaman yang baru ditinggalkan di DOM (tersembunyi), jadi halaman villa lain bisa
    // punya id yang sama: cari hanya di dalam halaman ini (section terdekat), bukan di seluruh dokumen
    const page = barEl.closest("section") ?? document;
    const content = page.querySelector("[data-tab-content]");
    const tabs = [...barEl.querySelectorAll<HTMLAnchorElement>("[data-tab]")];
    const targets = tabs.map((tab) => page.querySelector<HTMLElement>(`#${CSS.escape(tab.dataset.tab!)}`));
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // Klik tab: gulir ke bagian milik halaman ini (lompatan #id bawaan browser bisa mengenai halaman tersembunyi)
    const onClick = (event: MouseEvent) => {
      const tab = (event.target as Element).closest<HTMLAnchorElement>("[data-tab]");
      const target = tab ? targets[tabs.indexOf(tab)] : null;
      if (!tab || !target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
      history.replaceState(history.state, "", `#${tab.dataset.tab}`);
    };
    barEl.addEventListener("click", onClick);
    let current: number | null = null;
    let queued = false;

    const activeIndex = () => {
      const line = barEl.getBoundingClientRect().bottom + 48;
      if (!content || content.getBoundingClientRect().bottom < line) return -1;
      let index = -1;
      targets.forEach((section, i) => {
        if (section && section.getBoundingClientRect().top <= line) index = i;
      });
      return index;
    };

    const update = () => {
      queued = false;
      const index = activeIndex();
      if (index === current) return;
      current = index;

      // Semua ukuran dibaca dulu, baru ditulis, agar layout tidak dihitung ulang di tengah jalan
      const tab = tabs[index];
      const left = tab ? tab.offsetLeft : 0;
      const width = tab ? tab.offsetWidth : 0;
      const scrollLeft = barEl.scrollLeft;
      const visibleWidth = barEl.clientWidth;

      tabs.forEach((t, i) => (i === index ? t.setAttribute("aria-current", "true") : t.removeAttribute("aria-current")));
      if (!tab) {
        indicatorEl.style.opacity = "0";
        return;
      }
      indicatorEl.style.opacity = "1";
      indicatorEl.style.width = `${width}px`;
      indicatorEl.style.transform = `translateX(${left}px)`;

      // Di HP deretan tab bisa digeser: pastikan tab aktif terlihat
      if (left < scrollLeft || left + width > scrollLeft + visibleWidth) {
        barEl.scrollTo({ left: Math.max(left - 16, 0), behavior: reduceMotion ? "auto" : "smooth" });
      }
    };
    const queue = () => {
      if (queued) return;
      queued = true;
      requestAnimationFrame(update);
    };
    // Lebar tab berubah saat ukuran layar atau font berubah: hitung ulang posisi penandanya
    const remeasure = () => {
      current = null;
      queue();
    };

    window.addEventListener("scroll", queue, { passive: true });
    window.addEventListener("resize", remeasure);
    document.fonts?.ready.then(remeasure);
    update();
    return () => {
      barEl.removeEventListener("click", onClick);
      window.removeEventListener("scroll", queue);
      window.removeEventListener("resize", remeasure);
    };
  }, []);

  return (
    <div className="sticky top-[72px] z-30 -mx-4 mt-8 bg-sand-50/90 px-4 py-3 backdrop-blur-sm sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
      <div ref={bar} className="relative flex w-fit max-w-full gap-1 overflow-x-auto rounded-full border border-sand-200 bg-white p-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        {sections.map(([id, label]) => (
          <a
            key={id}
            href={`#${id}`}
            data-tab={id}
            className="relative z-10 whitespace-nowrap rounded-full px-3 py-2 text-sm font-semibold text-palm-900/65 transition-colors hover:text-palm-950 aria-[current=true]:text-white sm:px-4"
          >
            {label}
          </a>
        ))}
        <span
          ref={indicator}
          aria-hidden="true"
          className="pointer-events-none absolute bottom-1 left-0 top-1 w-0 rounded-full bg-palm-950 opacity-0 transition-[transform,width,opacity] duration-500 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none"
        />
      </div>
    </div>
  );
}
