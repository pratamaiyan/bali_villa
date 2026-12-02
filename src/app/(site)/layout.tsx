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
      <Motion />
    </>
  );
}
