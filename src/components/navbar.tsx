"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { Suspense, useEffect, useRef, useState } from "react";

const LINKS = [
  { label: "Beranda", href: "/", active: (path: string) => path === "/" },
  { label: "Villa", href: "/villas", active: (path: string) => path.startsWith("/villas") || path.startsWith("/villa/") },
  { label: "Tentang", href: "/about", active: (path: string) => path === "/about" },
  { label: "Kontak", href: "/contact", active: (path: string) => path === "/contact" },
];

/**
 * Navbar dengan penanda halaman aktif. Alamat halaman (usePathname) di route dinamis seperti /pesanan/[kode]
 * baru diketahui saat dibuka, jadi dibaca di dalam Suspense; sementara itu tampil navbar tanpa penanda.
 * Di halaman statis alamatnya sudah diketahui saat build, jadi navbar lengkap ikut tersusun.
 */
export function Navbar() {
  return (
    <Suspense fallback={<NavbarView pathname="" />}>
      <CurrentNavbar />
    </Suspense>
  );
}

function CurrentNavbar() {
  return <NavbarView pathname={usePathname()} />;
}

function NavbarView({ pathname }: { pathname: string }) {
  const [open, setOpen] = useState(false);
  const header = useRef<HTMLElement>(null);

  // Menu HP tertutup setiap kali pindah halaman
  const [shownFor, setShownFor] = useState(pathname);
  if (shownFor !== pathname) {
    setShownFor(pathname);
    setOpen(false);
  }

  // Navbar diberi bayangan setelah halaman discroll (atribut, tanpa render ulang React)
  useEffect(() => {
    let queued = false;
    const update = () => {
      queued = false;
      header.current?.toggleAttribute("data-scrolled", window.scrollY > 8);
    };
    const onScroll = () => {
      if (!queued) {
        queued = true;
        requestAnimationFrame(update);
      }
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    update();
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  return (
    <nav ref={header} data-site-header className="sticky top-0 z-50 border-b border-sand-200/70 bg-sand-50/90 backdrop-blur-lg">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="flex h-[72px] items-center justify-between">
          <Link href="/" className="font-display text-2xl font-semibold uppercase tracking-[0.22em] text-palm-950">
            Bali Villa
          </Link>

          <div className="hidden items-center gap-9 md:flex">
            {LINKS.map(({ label, href, active }) => {
              const current = active(pathname);
              return (
                <Link
                  key={href}
                  href={href}
                  aria-current={current ? "page" : undefined}
                  className={`relative py-2 text-sm font-medium transition ${current ? "text-palm-950" : "text-palm-900/65 hover:text-palm-950"}`}
                >
                  {label}
                  {current && <span className="absolute inset-x-0 bottom-0.5 h-px bg-clay-600" aria-hidden="true" />}
                </Link>
              );
            })}
          </div>

          <div className="hidden items-center gap-3 md:flex">
            <Link
              href="/cek-pesanan"
              className="inline-flex items-center rounded-[3px] bg-palm-900 px-5 py-2.5 text-sm font-semibold text-sand-50 transition hover:bg-palm-950 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2"
            >
              Cek Pesanan
            </Link>
          </div>

          <button
            type="button"
            onClick={() => setOpen((value) => !value)}
            className="-mr-2 flex h-10 w-10 items-center justify-center text-palm-950 md:hidden"
            aria-label="Menu"
            aria-expanded={open}
          >
            {open ? (
              <svg className="h-6 w-6" fill="none" stroke="currentColor" strokeWidth="1.6" viewBox="0 0 24 24">
                <path strokeLinecap="round" d="M6 6l12 12M18 6L6 18" />
              </svg>
            ) : (
              <svg className="h-6 w-6" fill="none" stroke="currentColor" strokeWidth="1.6" viewBox="0 0 24 24">
                <path strokeLinecap="round" d="M4 7h16M4 12h16M4 17h16" />
              </svg>
            )}
          </button>
        </div>

        {open && (
          <div data-menu className="border-t border-sand-200 pb-5 pt-2 md:hidden">
            {LINKS.map(({ label, href, active }, index) => {
              const current = active(pathname);
              return (
                <Link
                  key={href}
                  href={href}
                  style={{ "--i": index } as React.CSSProperties}
                  aria-current={current ? "page" : undefined}
                  className={`flex items-center justify-between border-b border-sand-200/70 py-3.5 font-display text-xl ${current ? "text-palm-950" : "text-palm-900/75"}`}
                >
                  {label}
                  {current && <span className="h-1.5 w-1.5 rounded-full bg-clay-600" aria-hidden="true" />}
                </Link>
              );
            })}
            <div style={{ "--i": LINKS.length } as React.CSSProperties} className="mt-5 space-y-2">
              <Link href="/cek-pesanan" className="flex w-full items-center justify-center rounded-[3px] bg-palm-900 px-5 py-3 text-sm font-semibold text-sand-50">
                Cek Pesanan
              </Link>
            </div>
          </div>
        )}
      </div>
    </nav>
  );
}
