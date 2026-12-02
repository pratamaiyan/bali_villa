import { Suspense } from "react";
import { Flash } from "@/components/flash";
import { Footer } from "@/components/footer";
import { Motion } from "@/components/motion";
import { Navbar } from "@/components/navbar";

// Kerangka halaman tamu: navbar, konten, footer, dan animasi di dalam halaman
export default function SiteLayout({ children }: LayoutProps<"/">) {
  return (
    <>
      <Navbar />
      <main>{children}</main>
      <Footer />
      {/* Motion membaca alamat halaman (usePathname); di route dinamis itu baru diketahui saat dibuka */}
      <Suspense fallback={null}>
        <Motion />
      </Suspense>
      {/* Notifikasi setelah aksi (?info=...); membaca query string, jadi di dalam Suspense */}
      <Suspense fallback={null}>
        <Flash />
      </Suspense>
    </>
  );
}
