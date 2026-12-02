import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { ContactForm, MapEmbed, OfficeHours, type HourRow } from "@/components/contact-parts";
import { Icon } from "@/components/icon";
import { unsplash } from "@/lib/photo";

export const metadata: Metadata = { title: "Hubungi Kami" };

// Data kontak cukup ditulis sekali di sini (footer masih menulis email dan nomor WhatsApp yang sama)
const WHATSAPP = { label: "+62 812-3456-7890", tel: "+6281234567890" };
const OFFICE_PHONE = { label: "(0361) 999-888", tel: "+62361999888" };
const EMAIL = "info@balivilla.com";
const ADDRESS = ["Jalan Raya Ubud No. 123", "Ubud, Gianyar", "Bali 80571"];
const WA_LINK = `https://wa.me/6281234567890?text=${encodeURIComponent("Halo Bali Villa, saya ingin bertanya tentang villa.")}`;
const MAPS_LINK = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${ADDRESS.join(", ")}, Indonesia`)}`;
// Peta OpenStreetMap di sekitar Jalan Raya Ubud (tidak butuh kunci API)
const MAP_EMBED = "https://www.openstreetmap.org/export/embed.html?bbox=115.2525%2C-8.5139%2C115.2725%2C-8.4999&layer=mapnik&marker=-8.5069%2C115.2625";

// Jam kantor dalam WITA (Bali). Hari ISO: 1 = Senin ... 7 = Minggu; null = tutup.
const HOURS: HourRow[] = [
  { label: "Senin – Jumat", days: [1, 2, 3, 4, 5], hours: ["09:00", "18:00"] },
  { label: "Sabtu", days: [6], hours: ["10:00", "16:00"] },
  { label: "Minggu", days: [7], hours: null },
];

const SUBJECTS: [string, string][] = [
  ["booking", "Pertanyaan pemesanan"],
  ["partnership", "Kerja sama"],
  ["complaint", "Keluhan"],
  ["feedback", "Feedback & saran"],
  ["other", "Lainnya"],
];
// Contoh isi pesan, berganti mengikuti topik yang dipilih
const HINTS: Record<string, string> = {
  "": "Tulis pertanyaan Anda. Bila tentang pesanan yang sudah ada, sertakan kode pesanannya (BV-…).",
  booking: "Contoh: Masih ada villa di Ubud untuk 4 orang pada 12–15 Januari? Untuk pesanan yang sudah ada, sertakan kode pesanan atau email yang dipakai saat memesan.",
  partnership: "Ceritakan villa atau usaha Anda: lokasinya, jumlah kamar, dan kerja sama yang Anda bayangkan.",
  complaint: "Sertakan kode pesanan (BV-…) dan ceritakan apa yang terjadi. Kami tanggapi secepatnya.",
  feedback: "Apa yang bisa kami perbaiki, atau apa yang sudah Anda sukai?",
  other: "Tulis pertanyaan Anda.",
};

const heading = "text-3xl font-light tracking-tight text-palm-950 sm:text-4xl";
const arrow = (
  <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
    <path strokeLinecap="round" strokeLinejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
  </svg>
);
const upRight = (
  <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
    <path strokeLinecap="round" strokeLinejoin="round" d="M7 17L17 7M9 7h8v8" />
  </svg>
);
const linkClass = "font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800";
const pillDark = "inline-flex items-center justify-center gap-2 rounded-full bg-palm-950 px-6 py-3 text-xs font-semibold text-sand-50 transition hover:bg-black";

const CHANNELS: [label: string, value: string, href: string, external: boolean, icon: string | null][] = [
  ["WhatsApp", WHATSAPP.label, WA_LINK, true, null],
  ["Email", EMAIL, `mailto:${EMAIL}`, false, "email"],
  ["Telepon kantor", OFFICE_PHONE.label, `tel:${OFFICE_PHONE.tel}`, false, "telephone"],
];

const FAQ: [question: string, answer: React.ReactNode][] = [
  ["Perlu membuat akun untuk memesan?", "Tidak. Cukup isi nama, email, tanggal, dan jumlah tamu di halaman villa. Kode pesanan langsung muncul setelah Anda memesan, jadi simpan baik-baik."],
  ["Kapan pesanan saya pasti?", "Pesanan baru berstatus menunggu konfirmasi. Setelah tim kami memeriksanya, statusnya menjadi dikonfirmasi dan kami mengirim email ke alamat yang Anda pakai saat memesan."],
  [
    "Bagaimana cara membatalkan pesanan?",
    <>
      Buka{" "}
      <Link href="/cek-pesanan" className={linkClass}>
        Cek Pesanan
      </Link>{" "}
      dengan email dan kode pesanan, lalu pilih Batalkan selama statusnya masih menunggu konfirmasi atau dikonfirmasi. Pengembalian dana mengikuti kebijakan pembatalan di halaman villa tersebut.
    </>,
  ],
  [
    "Bisakah mengubah tanggal atau jumlah tamu?",
    <>
      Belum bisa dilakukan sendiri.{" "}
      <a href="#kirim-pesan" className={linkClass}>
        Kirim pesan
      </a>{" "}
      berisi kode pesanan dan perubahan yang Anda inginkan, lalu kami cek ketersediaannya.
    </>,
  ],
  ["Bagaimana cara membayar?", "Tidak ada pembayaran saat memesan di situs ini. Kami menerima transfer bank, kartu kredit, dan e-wallet; detail pembayarannya disampaikan tim kami setelah pesanan dikonfirmasi."],
  ["Jam berapa check-in dan check-out?", "Umumnya check-in pukul 14.00 dan check-out pukul 11.00. Bila sebuah villa punya jam sendiri, jamnya tertulis di bagian Peraturan pada halaman villa itu."],
  ["Boleh membawa hewan peliharaan?", "Tergantung villanya. Periksa bagian Peraturan di halaman villa, atau tanyakan kepada kami sebelum memesan."],
  [
    "Kode pesanan saya hilang.",
    <>
      <Link href="/contact?subjek=booking#kirim-pesan" className={linkClass}>
        Kirim pesan
      </Link>{" "}
      dengan subjek Pertanyaan pemesanan dari email yang sama dengan saat memesan. Kami balas dengan kode pesanan Anda.
    </>,
  ],
];

// Form dengan topik yang dipilihkan lewat ?subjek= (mis. dari "Kode hilang?" di Cek Pesanan)
async function PresetContactForm({ searchParams }: { searchParams: PageProps<"/contact">["searchParams"] }) {
  const subjek = (await searchParams).subjek;
  const preset = typeof subjek === "string" && SUBJECTS.some(([key]) => key === subjek) ? subjek : "";
  return <ContactForm subjects={SUBJECTS} hints={HINTS} preset={preset} />;
}

export default function ContactPage({ searchParams }: PageProps<"/contact">) {
  const heroCrops: [number, number][] = [
    [800, 600],
    [1200, 700],
    [1600, 640],
    [2000, 800],
  ];
  const heroSrc = (w: number, h: number) => unsplash("1559628233-100c798642d4", w, h);

  return (
    <>
      {/* Pembuka: banner foto membulat setinggi separuh layar; isinya hanya judul dan dua tombol */}
      <section className="px-4 pt-6 sm:px-6 lg:px-8">
        <div className="relative isolate mx-auto flex min-h-[19rem] max-w-7xl items-end overflow-hidden rounded-[28px] bg-palm-900 lg:min-h-[max(19rem,calc((100svh-72px)/2))]">
          <img
            src={heroSrc(1600, 640)}
            srcSet={heroCrops.map(([w, h]) => `${heroSrc(w, h)} ${w}w`).join(", ")}
            sizes="(min-width: 1280px) 1216px, 100vw"
            alt="Sawah berundak Tegallalang di utara Ubud, dilihat dari udara saat matahari terbit"
            className="absolute inset-0 -z-10 h-full w-full object-cover"
            fetchPriority="high"
            data-kenburns="soft"
          />
          <div className="absolute inset-0 -z-10 bg-linear-to-t from-palm-950/80 via-palm-950/30 to-palm-950/5" />
          <div className="w-full px-6 pb-8 pt-20 sm:px-10 sm:pb-10">
            <h1 className="text-4xl font-bold uppercase leading-none tracking-tight text-white sm:text-6xl" data-intro="mist" style={{ "--intro": "120ms" } as React.CSSProperties}>
              Hubungi Kami
            </h1>
            <div className="mt-6 flex flex-wrap items-center gap-3" data-intro="" style={{ "--intro": "300ms" } as React.CSSProperties}>
              <a href="#kirim-pesan" className="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-xs font-semibold text-palm-950 transition hover:bg-sand-100">
                Kirim pesan
              </a>
              <a href={WA_LINK} target="_blank" rel="noopener" className="inline-flex items-center justify-center rounded-full border border-white/40 px-6 py-3 text-xs font-semibold text-white transition hover:border-white hover:bg-white/10">
                Chat WhatsApp
              </a>
            </div>
          </div>
        </div>
      </section>

      {/* Form, dengan jalur kontak langsung di bawah judulnya, dalam satu panel */}
      <section className="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid gap-12 rounded-[28px] bg-sand-100 px-5 py-10 sm:p-10 lg:grid-cols-12 lg:gap-10 lg:p-14">
          <div className="lg:col-span-5">
            <h2 className={heading} data-reveal="mist">
              Tulis <span className="font-semibold">kepada kami</span>
            </h2>

            {/* WhatsApp, email, dan telepon kantor dalam satu kotak */}
            <ul role="list" aria-label="Kontak langsung" className="mt-6 max-w-md divide-y divide-sand-200 overflow-hidden rounded-[20px] border border-sand-200 bg-white" data-reveal="">
              {CHANNELS.map(([label, value, href, external, icon]) => (
                <li key={label}>
                  <a href={href} {...(external ? { target: "_blank", rel: "noopener" } : {})} className="group flex items-center gap-4 p-3 pr-4 transition hover:bg-sand-50">
                    <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sand-100">
                      {icon ? (
                        <Icon name={icon} className="h-5 w-5" />
                      ) : (
                        <svg className="h-5 w-5 text-palm-950 opacity-80" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                          <path d="M12 3C6.9 3 3 6.6 3 11c0 2.1.9 4 2.4 5.4L4.5 21l4.4-1.9c1 .3 2 .4 3.1.4 5.1 0 9-3.6 9-8.5S17.1 3 12 3z" />
                        </svg>
                      )}
                    </span>
                    <span className="min-w-0 flex-1">
                      <span className="block text-xs text-palm-900/55">{label}</span>
                      <span className="block truncate font-semibold text-palm-950">{value}</span>
                    </span>
                    <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-palm-900/15 text-palm-950 transition group-hover:border-palm-950 group-hover:bg-palm-950 group-hover:text-white">
                      {external ? upRight : arrow}
                    </span>
                  </a>
                </li>
              ))}
            </ul>

            <div className="mt-8 max-w-md space-y-4 text-sm leading-relaxed text-palm-900/70" data-reveal="">
              <p>Pesan dibaca langsung oleh tim kami di Ubud dan dibalas lewat email dalam satu hari kerja.</p>
              <p>
                Sudah punya kode pesanan? Status, pembatalan, dan ulasan bisa Anda urus sendiri lewat{" "}
                <Link href="/cek-pesanan" className={linkClass}>
                  Cek Pesanan
                </Link>
                .
              </p>
              <p>
                Sedang menginap dan butuh bantuan segera? Telepon atau WhatsApp{" "}
                <a href={`tel:${WHATSAPP.tel}`} className={`whitespace-nowrap ${linkClass}`}>
                  {WHATSAPP.label}
                </a>{" "}
                kapan saja, termasuk di luar jam kantor.
              </p>
            </div>
          </div>

          {/* Tujuan #kirim-pesan: tombol di atas, FAQ, dan "Kode hilang?" langsung mendarat di form */}
          <div id="kirim-pesan" className="scroll-mt-28 lg:col-span-7 lg:border-l lg:border-palm-900/10 lg:pl-10">
            <Suspense fallback={<ContactForm subjects={SUBJECTS} hints={HINTS} preset="" />}>
              <PresetContactForm searchParams={searchParams} />
            </Suspense>
          </div>
        </div>
      </section>

      {/* Jam kantor: panel gelap membulat */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid items-center gap-10 rounded-[28px] bg-palm-950 px-5 py-10 text-sand-100 sm:p-10 lg:grid-cols-2 lg:gap-14 lg:p-14">
          <div>
            <h2 className="max-w-md text-3xl font-light leading-tight tracking-tight text-white sm:text-4xl" data-reveal="mist">
              Ada orang di kantor, <span className="font-semibold">enam hari seminggu.</span>
            </h2>
            <p className="mt-4 max-w-md text-sm leading-relaxed text-sand-200/70" data-reveal="">
              Semua jam dalam WITA (GMT+8), satu jam lebih cepat dari WIB. Pesan yang masuk di luar jam ini kami balas begitu kantor buka.
            </p>
            <OfficeHours rows={HOURS} />
          </div>
          <div className="overflow-hidden rounded-[20px] bg-palm-900" data-reveal="">
            <img
              src={unsplash("1557093793-d149a38a1be8", 900, 900)}
              srcSet={`${unsplash("1557093793-d149a38a1be8", 600, 600)} 600w, ${unsplash("1557093793-d149a38a1be8", 900, 900)} 900w, ${unsplash("1557093793-d149a38a1be8", 1200, 1200)} 1200w`}
              sizes="(min-width: 1280px) 560px, (min-width: 1024px) 45vw, 100vw"
              alt="Dua orang berjalan di pematang sawah berundak dekat sebuah gubuk di Bali"
              loading="lazy"
              className="aspect-[4/3] w-full object-cover lg:aspect-square"
            />
          </div>
        </div>
      </section>

      {/* Lokasi kantor: peta membulat dengan kartu alamat di atasnya (layar lebar) atau di bawahnya (HP) */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 className={`${heading} text-center`} data-reveal="mist">
          Temukan kami <span className="font-semibold">di Ubud</span>
        </h2>
        <p className="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal="">
          Kantor kami kecil, jadi kabari dulu sebelum mampir agar ada yang menyambut Anda.
        </p>
        <div className="relative mt-12" data-reveal="">
          <MapEmbed src={MAP_EMBED} title="Peta lokasi kantor Bali Villa di Jalan Raya Ubud" className="h-[22rem] overflow-hidden rounded-[28px] bg-sand-200 grayscale-[25%] sm:h-[28rem] lg:h-[32rem]" />
          <div className="mt-4 rounded-[20px] border border-sand-200 bg-white p-6 lg:absolute lg:bottom-6 lg:left-6 lg:mt-0 lg:w-[22rem] lg:border-white/70 lg:bg-white/85 lg:shadow-soft lg:backdrop-blur-md">
            <p className="text-xs text-palm-900/55">Kantor Bali Villa</p>
            <address className="mt-1 font-semibold not-italic leading-relaxed text-palm-950">
              {ADDRESS.map((line, index) => (
                <span key={line}>
                  {line}
                  {index < ADDRESS.length - 1 && <br />}
                </span>
              ))}
            </address>
            <a href={MAPS_LINK} target="_blank" rel="noopener" className={`${pillDark} mt-5`}>
              Buka di Google Maps {upRight}
            </a>
          </div>
        </div>
      </section>

      {/* Pertanyaan umum */}
      <section id="faq" className="mx-auto mt-24 max-w-7xl scroll-mt-24 px-4 sm:px-6 lg:px-8">
        <h2 className={`${heading} text-center`} data-reveal="mist">
          Pertanyaan <span className="font-semibold">umum</span>
        </h2>
        <p className="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal="">
          Mungkin jawabannya sudah ada di sini.
        </p>
        <dl className="mt-12 grid gap-4 md:grid-cols-2">
          {FAQ.map(([question, answer]) => (
            <div key={question} className="rounded-[20px] border border-sand-200 bg-white p-6 sm:p-7" data-reveal="">
              <dt className="font-semibold text-palm-950">{question}</dt>
              <dd className="mt-2 text-sm leading-relaxed text-palm-900/70">{answer}</dd>
            </div>
          ))}
        </dl>
        <p className="mt-8 text-center text-sm text-palm-900/70" data-reveal="">
          Belum terjawab?{" "}
          <a href="#kirim-pesan" className={linkClass}>
            Kirim pesan
          </a>{" "}
          dan kami bantu.
        </p>
      </section>

      {/* Ajakan: panel kaca di atas foto */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal="">
          <img src={unsplash("1531662439848-a7ed93c51468", 1600, 700)} alt="" loading="lazy" className="absolute inset-0 -z-10 h-full w-full object-cover" />
          <div className="absolute inset-0 -z-10 bg-palm-950/15" />
          <div className="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 className="text-2xl font-semibold text-palm-950">Saatnya memilih villa Anda.</h2>
            <p className="mt-3 text-sm leading-relaxed text-palm-900/70">Bandingkan villa menurut kawasan, harga, dan rating, lalu pesan tanpa akun.</p>
            <div className="mt-6 flex flex-wrap justify-center gap-3">
              <Link href="/villas" className="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">
                Lihat villa
              </Link>
              <Link href="/cek-pesanan" className="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900">
                Cek pesanan
              </Link>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
