import Link from "next/link";
import type { ReactNode } from "react";
import { PER_PAGE } from "@/lib/admin/data";
import { btnGhost, card, eyebrow, pageTitle } from "@/lib/admin/ui";

// Potongan tampilan yang dipakai banyak halaman admin

export function PageHeader({ kicker, title, description, action }: { kicker: string; title: string; description?: ReactNode; action?: ReactNode }) {
  return (
    <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div className="min-w-0">
        <p className={eyebrow}>{kicker}</p>
        <h1 className={pageTitle}>{title}</h1>
        {description && <p className="mt-2 text-sm text-palm-900/65">{description}</p>}
      </div>
      {action && <div className="self-start sm:self-auto">{action}</div>}
    </div>
  );
}

export function BackLink({ href, children }: { href: string; children: ReactNode }) {
  return (
    <Link href={href} className="mb-5 inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900">
      <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
        <path strokeLinecap="round" strokeLinejoin="round" d="M15 19l-7-7 7-7" />
      </svg>
      {children}
    </Link>
  );
}

/** Kartu angka ringkasan */
export function Stat({ label, value, color = "text-palm-900" }: { label: string; value: ReactNode; color?: string }) {
  return (
    <div className={`${card} p-5`}>
      <p className="text-xs font-semibold uppercase tracking-wider text-palm-900/55">{label}</p>
      <p className={`mt-2 font-display text-3xl font-semibold ${color}`}>{value}</p>
    </div>
  );
}

export function EmptyState({ title, children }: { title: string; children: ReactNode }) {
  return (
    <div className="px-6 py-20 text-center">
      <h3 className="font-display text-xl font-semibold text-palm-900">{title}</h3>
      <p className="mt-1 text-sm text-palm-900/60">{children}</p>
    </div>
  );
}

/** Halaman sebelumnya/berikutnya; href(page) menyusun alamatnya */
export function Pagination({ page, total, href }: { page: number; total: number; href: (page: number) => string }) {
  const last = Math.max(1, Math.ceil(total / PER_PAGE));
  if (last === 1 && page === 1) return null;
  const link = `${btnGhost} px-4! py-2!`;

  return (
    <nav className="flex items-center justify-between gap-3 border-t border-sand-100 bg-sand-50 px-6 py-4 text-sm" aria-label="Halaman">
      {page > 1 ? (
        <Link href={href(Math.min(page - 1, last))} className={link}>
          Sebelumnya
        </Link>
      ) : (
        <span />
      )}
      <span className="text-palm-900/60">
        Halaman {Math.min(page, last)} dari {last}
      </span>
      {page < last ? (
        <Link href={href(page + 1)} className={link}>
          Berikutnya
        </Link>
      ) : (
        <span />
      )}
    </nav>
  );
}

/** Tampilan sementara selama data halaman admin dimuat */
export function Loading() {
  return (
    <div className="animate-pulse space-y-4" role="status" aria-label="Memuat">
      <div className="h-10 w-56 rounded-xl bg-sand-200" />
      <div className="h-28 rounded-2xl bg-sand-200/70" />
      <div className="h-64 rounded-2xl bg-sand-200/50" />
    </div>
  );
}
