"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { Suspense, useState, type ReactNode } from "react";
import { Icon } from "@/components/icon";

// Menu admin: tetap di kiri pada layar lebar, laci geser di HP

const NAV: [label: string, href: string, section: string, icon: string][] = [
  ["Dashboard", "/admin/dashboard", "/admin/dashboard", "computer"],
  ["Booking", "/admin/bookings", "/admin/booking", "calendar-outline"],
  ["Villa", "/admin/villas", "/admin/villa", "bedroom"],
  ["Pesan", "/admin/messages", "/admin/message", "email"],
  ["Laporan", "/admin/reports", "/admin/reports", "pie-chart"],
];

function House({ className }: { className: string }) {
  return (
    <svg className={className} fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
      <path strokeLinecap="round" strokeLinejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-5h4v5" />
    </svg>
  );
}

type NavProps = { badge: ReactNode; onNavigate: () => void };

/** pathname "" dipakai saat alamatnya belum diketahui (fallback Suspense) */
function NavLinks({ pathname, badge, onNavigate }: NavProps & { pathname: string }) {
  return (
    <nav className="mt-6 flex-1 space-y-1 overflow-y-auto px-3" aria-label="Menu admin">
      {NAV.map(([label, href, section, icon]) => {
        // "/admin/booking" mencakup /admin/bookings dan /admin/booking/5
        const active = pathname.startsWith(section);
        return (
          <Link
            key={href}
            href={href}
            onClick={onNavigate}
            aria-current={active ? "page" : undefined}
            className={`flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition ${active ? "bg-white/10 text-white" : "text-sand-200/70 hover:bg-white/5 hover:text-white"}`}
          >
            <Icon name={icon} light className={`h-5 w-5 ${active ? "opacity-100!" : "opacity-60!"}`} />
            {label}
            {label === "Pesan" && badge}
          </Link>
        );
      })}
    </nav>
  );
}

function CurrentNavLinks(props: NavProps) {
  return <NavLinks pathname={usePathname()} {...props} />;
}

/** badge (jumlah pesan baru) dan account (nama admin + keluar) dirender di server oleh layout */
export function AdminSidebar({ badge, account }: { badge: ReactNode; account: ReactNode }) {
  const [open, setOpen] = useState(false);
  const close = () => setOpen(false);

  return (
    <div onKeyDown={(event) => event.key === "Escape" && close()}>
      <header className="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-sand-200 bg-sand-50/90 px-4 backdrop-blur-sm lg:hidden">
        <Link href="/admin/dashboard" className="flex items-center gap-2.5">
          <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-palm-800 text-sand-100">
            <House className="h-4 w-4" />
          </span>
          <span className="font-display text-lg font-semibold text-palm-900">Admin</span>
        </Link>
        <button type="button" onClick={() => setOpen(true)} className="flex h-10 w-10 items-center justify-center rounded-full border border-sand-200 bg-white text-palm-900" aria-label="Buka menu" aria-expanded={open}>
          <svg className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
            <path strokeLinecap="round" d="M4 7h16M4 12h16M4 17h16" />
          </svg>
        </button>
      </header>

      {open && <div onClick={close} className="fixed inset-0 z-40 bg-palm-950/50 backdrop-blur-sm lg:hidden" />}

      {/* Saat tertutup di HP, laci disembunyikan juga dari keyboard (invisible) */}
      <aside
        data-open={open || undefined}
        className="invisible fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-palm-950 text-sand-100 transition-[translate,visibility] duration-200 data-open:visible data-open:translate-x-0 lg:visible lg:translate-x-0"
      >
        <div className="flex h-16 items-center justify-between px-6">
          <Link href="/admin/dashboard" onClick={close} className="flex items-center gap-2.5">
            <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-sand-100 text-palm-900">
              <House className="h-5 w-5" />
            </span>
            <span>
              <span className="block font-display text-lg font-semibold leading-none">Bali Villa</span>
              <span className="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-clay-300">Admin</span>
            </span>
          </Link>
          <button type="button" onClick={close} className="-m-2 p-2 text-sand-200/60 hover:text-white lg:hidden" aria-label="Tutup menu">
            <svg className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
              <path strokeLinecap="round" d="M6 6l12 12M18 6L6 18" />
            </svg>
          </button>
        </div>

        <Suspense fallback={<NavLinks pathname="" badge={badge} onNavigate={close} />}>
          <CurrentNavLinks badge={badge} onNavigate={close} />
        </Suspense>

        <div className="border-t border-white/10 p-3">
          <Link href="/" onClick={close} className="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-sand-200/70 transition hover:bg-white/5 hover:text-white">
            <svg className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
              <path strokeLinecap="round" strokeLinejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            Lihat situs
          </Link>
          {account}
        </div>
      </aside>
    </div>
  );
}
