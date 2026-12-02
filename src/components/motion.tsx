"use client";

import { usePathname } from "next/navigation";
import { useEffect } from "react";

// Menjalankan animasi data-reveal, data-count, data-kenburns, dan foto yang memudar masuk (CSS-nya di
// globals.css). Port dari layouts/_motion.blade.php. Bedanya dengan Laravel: Next.js berpindah halaman
// tanpa memuat ulang, jadi elemen baru ditemukan lewat MutationObserver, bukan sekali saat halaman dibuka.
// Status animasi memakai atribut data-*, dan angka diperbarui lewat node teksnya, tanpa render ulang React.

declare global {
  interface Window {
    __bvMotion?: boolean;
  }
}

const STEP = 80; // jeda antarelemen yang masuk layar bersamaan (ms)
const MAX_STEPS = 7; // jeda terpanjang = STEP x MAX_STEPS
const SETTLE = 1800; // durasi animasi muncul terpanjang, termasuk batang rating (ms)
let introUntil = 0;

const EASE = "cubic-bezier(.22, 1, .36, 1)";
const PRESETS: Record<string, { keyframes: Keyframe[]; options: KeyframeAnimationOptions }> = {
  bump: {
    keyframes: [{ transform: "scale(1)" }, { transform: "scale(1.1)", color: "#c0532f", offset: 0.35 }, { transform: "scale(1)" }],
    options: { duration: 500, easing: EASE },
  },
  pop: {
    keyframes: [{ transform: "scale(1)" }, { transform: "scale(1.08)", offset: 0.4 }, { transform: "scale(1)" }],
    options: { duration: 450, easing: "cubic-bezier(.34, 1.56, .64, 1)" },
  },
  star: {
    keyframes: [{ transform: "scale(1)" }, { transform: "scale(1.3) rotate(-10deg)", offset: 0.4 }, { transform: "scale(.92)", offset: 0.7 }, { transform: "scale(1)" }],
    options: { duration: 550, easing: EASE },
  },
};

/** Animasi singkat yang dipicu komponen (mis. total harga berdenyut saat berubah) */
export function animate(el: Element | null, name: keyof typeof PRESETS, delay = 0) {
  const preset = PRESETS[name];
  if (!el || !preset || !document.documentElement.hasAttribute("data-motion")) return;
  const id = `bv-${name}`;
  el.getAnimations().forEach((animation) => animation.id === id && animation.cancel());
  el.animate(preset.keyframes, { ...preset.options, delay, fill: "backwards", id });
}

function finish(el: HTMLElement) {
  el.removeAttribute("data-reveal");
  el.removeAttribute("data-reveal-delay");
  el.removeAttribute("data-shown");
  el.style.removeProperty("--reveal-delay");
}

// Tampil seketika tanpa memicu transisi milik elemen itu sendiri; satu kali hitung layout untuk semuanya
function showNow(list: HTMLElement[]) {
  if (!list.length) return;
  const saved = list.map((el) => {
    const transition = el.style.transition;
    el.style.transition = "none";
    finish(el);
    return transition;
  });
  void document.documentElement.offsetWidth;
  list.forEach((el, i) => (el.style.transition = saved[i]));
}

function countUp(el: HTMLElement, delay: number) {
  const nodes = [...el.querySelectorAll<HTMLElement>("[data-count]")];
  if (el.hasAttribute("data-count")) nodes.unshift(el);
  for (const node of nodes) {
    // Hanya angka milik elemen ini, bukan milik data-reveal lain di dalamnya
    if (node.closest("[data-reveal]") !== el) continue;
    const textNode = node.firstChild;
    if (!textNode || textNode.nodeType !== Node.TEXT_NODE || node.childNodes.length !== 1) continue;
    const text = (textNode as Text).data;
    const match = text.match(/^(\s*\D*?)(\d+)([\s\S]*)$/);
    if (!match) continue;
    const target = Number.parseInt(match[2], 10);
    (textNode as Text).data = `${match[1]}0${match[3]}`;
    window.setTimeout(() => {
      let start: number | null = null;
      let shown = 0;
      const step = (now: number) => {
        start ??= now;
        const t = Math.min((now - start) / 1400, 1);
        if (t >= 1) {
          (textNode as Text).data = text;
          return;
        }
        const value = Math.round((1 - Math.pow(1 - t, 3)) * target);
        if (value !== shown) {
          shown = value;
          (textNode as Text).data = `${match[1]}${value}${match[3]}`;
        }
        requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    }, delay);
  }
}

// Foto yang belum termuat disembunyikan lalu memudar masuk; Ken Burns mulai setelah foto termuat
function prepareImage(img: HTMLImageElement) {
  if (img.hasAttribute("data-img-seen") || img.getAttribute("aria-hidden") === "true" || !img.closest("main")) return;
  img.setAttribute("data-img-seen", "");
  const kenburns = img.hasAttribute("data-kenburns");
  if (img.complete) {
    if (kenburns) img.setAttribute("data-loaded", "");
    return;
  }
  img.setAttribute("data-img", "loading");
  const done = () => {
    img.setAttribute("data-img", "in");
    if (kenburns) img.setAttribute("data-loaded", "");
    window.setTimeout(() => img.removeAttribute("data-img"), 1000);
  };
  img.addEventListener("load", done, { once: true });
  img.addEventListener("error", done, { once: true });
}

export function Motion() {
  const pathname = usePathname();

  // Halaman baru: jeda data-reveal-delay berlaku lagi selama 1,5 detik pertama
  useEffect(() => {
    introUntil = performance.now() + 1500;
  }, [pathname]);

  useEffect(() => {
    window.__bvMotion = true;
    const root = document.documentElement;
    // Tanpa data-motion (kurangi gerakan, atau skrip pengaman sudah mencabutnya): semua langsung tampil
    if (!root.hasAttribute("data-motion")) return;

    const timers = new Set<number>();
    const observed = new WeakSet<Element>();

    const reveal = new IntersectionObserver(
      (entries) => {
        const entering: IntersectionObserverEntry[] = [];
        const passed: HTMLElement[] = [];
        for (const entry of entries) {
          const el = entry.target as HTMLElement;
          if (!el.hasAttribute("data-reveal")) reveal.unobserve(el);
          else if (entry.isIntersecting) entering.push(entry);
          else if (entry.boundingClientRect.bottom <= 0) {
            // Sudah terlewat (halaman dibuka di tengah, atau elemennya tersembunyi): tampil tanpa animasi
            reveal.unobserve(el);
            passed.push(el);
          }
        }
        showNow(passed);
        if (!entering.length) return;

        // Urut per baris lalu dari kiri, agar kartu dalam satu grid muncul bergiliran
        entering.sort((a, b) => {
          const dy = a.boundingClientRect.top - b.boundingClientRect.top;
          return Math.abs(dy) > 8 ? dy : a.boundingClientRect.left - b.boundingClientRect.left;
        });
        const intro = performance.now() < introUntil;
        const batch: HTMLElement[] = [];
        let longest = 0;
        entering.forEach((entry, i) => {
          const el = entry.target as HTMLElement;
          reveal.unobserve(el);
          const total = Math.min(i, MAX_STEPS) * STEP + (intro ? Number.parseInt(el.getAttribute("data-reveal-delay") ?? "", 10) || 0 : 0);
          el.style.setProperty("--reveal-delay", `${total}ms`);
          el.setAttribute("data-shown", "");
          countUp(el, total);
          batch.push(el);
          longest = Math.max(longest, total);
        });
        // Satu timer per kelompok: atributnya dihapus bersamaan setelah animasi selesai
        const timer = window.setTimeout(() => {
          timers.delete(timer);
          batch.forEach(finish);
        }, longest + SETTLE);
        timers.add(timer);
      },
      { rootMargin: "0px 0px -60px 0px" },
    );

    const scan = (scope: Element | Document) => {
      const targets = scope instanceof Element && scope.matches("[data-reveal]") ? [scope] : [];
      targets.push(...scope.querySelectorAll("[data-reveal]"));
      for (const el of targets) {
        if (observed.has(el)) continue;
        observed.add(el);
        reveal.observe(el);
      }
      const images = scope instanceof HTMLImageElement ? [scope] : [...scope.querySelectorAll("img")];
      images.forEach(prepareImage);
    };

    try {
      scan(document);
    } catch (error) {
      // Jangan biarkan konten tersembunyi bila ada yang gagal
      root.removeAttribute("data-motion");
      console.error(error);
      return;
    }

    // Halaman baru (navigasi tanpa memuat ulang) dan konten yang menyusul (Suspense) ikut dianimasikan
    const mutations = new MutationObserver((records) => {
      for (const record of records) {
        record.addedNodes.forEach((node) => {
          if (node instanceof Element) scan(node);
        });
      }
    });
    mutations.observe(document.body, { childList: true, subtree: true });

    return () => {
      mutations.disconnect();
      reveal.disconnect();
      timers.forEach((timer) => window.clearTimeout(timer));
    };
  }, []);

  return null;
}
