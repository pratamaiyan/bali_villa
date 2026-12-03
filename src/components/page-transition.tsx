import { ViewTransition, type ReactNode } from "react";

// Transisi antarhalaman "kabut pagi" (CSS-nya di globals.css), pengganti layouts/_page-transition di Laravel.
// Memakai <ViewTransition> React; browser tanpa View Transitions pindah halaman seperti biasa.

/**
 * Pembungkus isi satu halaman: memudar keluar saat ditinggalkan, muncul dari kabut saat dibuka. Dipasang di
 * setiap page.tsx, bukan di layout (layout tidak ikut berganti). Satu <div> agar difoto sebagai satu bagian.
 */
export function PageTransition({ children }: { children: ReactNode }) {
  return (
    <ViewTransition enter="page-in" exit="page-out" default="none">
      <div>{children}</div>
    </ViewTransition>
  );
}

/** Foto villa yang sama di dua halaman meluncur dan berubah ukuran (kartu <-> foto utama) */
export function VillaPhotoTransition({ id, children }: { id: number; children: ReactNode }) {
  return (
    <ViewTransition name={`villa-photo-${id}`} share="villa-photo" default="none">
      {children}
    </ViewTransition>
  );
}
