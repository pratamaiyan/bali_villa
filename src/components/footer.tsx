import Link from "next/link";
import { cacheLife } from "next/cache";
import { Icon } from "@/components/icon";

// Tahun dibaca saat halaman disusun lalu di-cache; cukup diperbarui sehari sekali
async function CurrentYear() {
  "use cache";
  cacheLife("days");
  return <>{new Date().getFullYear()}</>;
}

const linkClass = "inline-block py-1.5 transition hover:text-white";
const headingClass = "mb-4 text-xs font-bold uppercase tracking-[0.18em] text-clay-300";

export function Footer() {
  return (
    <footer className="mt-24 bg-palm-950 text-sand-100">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-12 md:grid-cols-12">
          <div className="md:col-span-5" data-reveal>
            <Link href="/" className="font-display text-2xl font-semibold uppercase tracking-[0.22em] text-sand-50">
              Bali Villa
            </Link>
            <p className="mt-5 max-w-sm text-sm leading-relaxed text-sand-200/70">
              Platform terpercaya untuk menemukan dan memesan villa terbaik di Bali, dengan harga yang jujur dan pelayanan yang hangat.
            </p>
          </div>

          <div className="md:col-span-2" data-reveal>
            <h4 className={headingClass}>Menu</h4>
            <ul className="space-y-0.5 text-sm text-sand-200/70">
              <li><Link href="/" className={linkClass}>Beranda</Link></li>
              <li><Link href="/villas" className={linkClass}>Villa</Link></li>
              <li><Link href="/cek-pesanan" className={linkClass}>Cek Pesanan</Link></li>
              <li><Link href="/about" className={linkClass}>Tentang Kami</Link></li>
              <li><Link href="/contact" className={linkClass}>Kontak</Link></li>
            </ul>
          </div>

          <div className="md:col-span-2" data-reveal>
            <h4 className={headingClass}>Informasi</h4>
            <ul className="space-y-0.5 text-sm text-sand-200/70">
              <li><a href="#" className={linkClass}>Syarat &amp; Ketentuan</a></li>
              <li><a href="#" className={linkClass}>Kebijakan Privasi</a></li>
              <li><Link href="/contact#faq" className={linkClass}>FAQ</Link></li>
              <li><a href="#" className={linkClass}>Blog</a></li>
            </ul>
          </div>

          <div className="md:col-span-3" data-reveal>
            <h4 className={headingClass}>Hubungi Kami</h4>
            <ul className="space-y-3.5 text-sm text-sand-200/70">
              <li className="flex items-center gap-3"><Icon name="email" light className="h-5 w-5" />info@balivilla.com</li>
              <li className="flex items-center gap-3"><Icon name="telephone" light className="h-5 w-5" />+62 812-3456-7890</li>
              <li className="flex items-center gap-3"><Icon name="location" light className="h-5 w-5" />Ubud, Bali, Indonesia</li>
            </ul>
          </div>
        </div>

        <div className="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-xs text-sand-200/50 sm:flex-row">
          <p>&copy; <CurrentYear /> Bali Villa. Semua hak dilindungi.</p>
          <div className="flex gap-6">
            <a href="#" className="inline-block py-2 transition hover:text-white">Facebook</a>
            <a href="#" className="inline-block py-2 transition hover:text-white">Instagram</a>
            <a href="#" className="inline-block py-2 transition hover:text-white">Twitter</a>
          </div>
        </div>
      </div>
    </footer>
  );
}
