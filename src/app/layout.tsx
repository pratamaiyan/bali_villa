import type { Metadata } from "next";
import { Cormorant_Garamond, Manrope } from "next/font/google";
import "./globals.css";

const manrope = Manrope({
  variable: "--font-manrope",
  subsets: ["latin"],
  weight: ["200", "300", "400", "500", "600", "700"],
});

const cormorant = Cormorant_Garamond({
  variable: "--font-cormorant",
  subsets: ["latin"],
  weight: ["500", "600", "700"],
  style: ["normal", "italic"],
});

export const metadata: Metadata = {
  title: {
    default: "Bali Villa - Sewa Villa Privat di Bali",
    template: "%s - Bali Villa",
  },
  description: "Villa privat pilihan di Bali. Pesan tanpa akun, total biaya terlihat sebelum memesan.",
};

// Dijalankan sebelum halaman pertama kali tampil: atribut data-motion menyalakan keadaan awal animasi
// (lihat globals.css) agar elemen yang akan muncul tidak berkedip. Bila komponen Motion tidak sempat
// berjalan (JavaScript gagal dimuat), atribut itu dicabut lagi supaya konten tidak tetap tersembunyi.
const motionBootstrap = `(function(){try{var r=document.documentElement;var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;if(reduce||!('IntersectionObserver' in window))return;r.setAttribute('data-motion','');setTimeout(function(){if(!window.__bvMotion)r.removeAttribute('data-motion')},4000)}catch(e){}})();`;

export default function RootLayout({ children }: LayoutProps<"/">) {
  return (
    // suppressHydrationWarning: skrip di atas menambah atribut data-motion sebelum React mengambil alih
    <html
      lang="id"
      data-scroll-behavior="smooth"
      className={`${manrope.variable} ${cormorant.variable} scroll-smooth`}
      suppressHydrationWarning
    >
      <head>
        <script dangerouslySetInnerHTML={{ __html: motionBootstrap }} />
      </head>
      <body className="bg-sand-50 font-sans text-palm-950 antialiased">{children}</body>
    </html>
  );
}
