import Link from "next/link";
import { Carousel } from "@/components/carousel";
import { HeroSearch } from "@/components/hero-search";
import { VillaCard } from "@/components/villa-card";
import { getActiveVillas, getReviews, getReviewSummary } from "@/lib/data";
import { areaOf, areaPhrase, formatRating } from "@/lib/format";
import { mdCols } from "@/lib/grid";
import { unsplash } from "@/lib/photo";
import { AREA_INFO, buildAreas } from "@/lib/villa";

// Beranda versi landing-baru: hero dengan kolom cari, kartu angka, kategori bento, deretan villa, galeri,
// testimoni, dan form kontak. Palet palm/clay/sand, data asli dari Supabase.

const PRICE_LABELS: [string, string][] = [
  ["0-500", "Di bawah Rp 500 rb"],
  ["500-1000", "Rp 500 rb – 1 jt"],
  ["1000-2000", "Rp 1 – 2 jt"],
  ["2000+", "Di atas Rp 2 jt"],
];
const RATING_LABELS: [string, string][] = [
  ["4", "4 bintang ke atas"],
  ["3", "3 bintang ke atas"],
  ["2", "2 bintang ke atas"],
];

const REASONS = [
  ["Villa yang kami kenal", "Setiap villa di katalog sudah kami datangi sendiri, jadi foto dan keterangannya sesuai dengan yang Anda temui saat tiba."],
  ["Pesan tanpa akun", "Cukup nama dan email. Total biaya terlihat sebelum Anda memesan, dan kode pesanan langsung muncul."],
  ["Bisa dibatalkan sendiri", "Rencana berubah? Buka Cek Pesanan dengan email dan kode pesanan, lalu batalkan."],
];
const CARE = [
  ["Konfirmasi lewat email", "Tim kami memeriksa setiap pesanan dan mengirim email begitu pesanan dikonfirmasi."],
  ["Bantuan lewat WhatsApp", "Tanyakan tanggal, kapasitas, atau jarak ke pantai di jam kantor. Tamu yang sedang menginap bisa menghubungi kami kapan saja."],
  ["Pesanan diatur sendiri", "Lihat status, batalkan, atau tulis ulasan lewat Cek Pesanan, cukup dengan email dan kode pesanan."],
  ["Ulasan dari tamu yang menginap", "Ulasan hanya bisa ditulis untuk pesanan yang sudah selesai, jadi rating di setiap villa datang dari tamu sungguhan."],
];
const GALLERY: [id: string, alt: string, caption: string | null][] = [
  ["1555400038-63f5ba517a47", "Sawah berundak Tegallalang di utara Ubud", "Ubud"],
  ["1554445525-07d0b1819efa", "Matahari terbenam di Pantai Seminyak", "Seminyak"],
  ["1558005530-a7958896ec60", "Sawah berundak hijau dengan gunung di kejauhan", null],
  ["1491203856790-e013e361c22d", "Peselancar membawa papan di Pantai Kuta", "Kuta"],
  ["1571003123894-1f0594d2b5d9", "Gazebo bertirai di tepi kolam renang saat senja", null],
];
const GALLERY_PLACE = [
  "col-span-2 aspect-[16/10] md:col-span-1 md:row-span-2 md:aspect-auto",
  "aspect-square md:aspect-auto",
  "aspect-square md:col-span-2 md:aspect-auto",
  "aspect-square md:aspect-auto",
  "aspect-square md:col-span-2 md:aspect-auto",
];
// Susunan bento (tinggi-kecil-kecil-tinggi) hanya pas untuk empat ubin
const TILE_PLACE = ["md:row-span-2", "md:col-start-2 md:row-start-1", "md:col-start-2 md:row-start-2", "md:col-start-3 md:row-span-2 md:row-start-1"];

const WA_LINK = `https://wa.me/6281234567890?text=${encodeURIComponent("Halo Bali Villa, saya ingin bertanya tentang villa.")}`;
const heading = "text-center text-3xl font-light tracking-tight text-palm-950 sm:text-4xl";
const field =
  "w-full rounded-xl border border-palm-900/15 bg-white px-4 py-3 text-sm text-palm-950 placeholder:text-palm-900/35 transition focus:border-palm-700 focus:outline-hidden focus:ring-4 focus:ring-palm-500/10";
const upRight = (
  <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
    <path strokeLinecap="round" strokeLinejoin="round" d="M7 17L17 7M9 7h8v8" />
  </svg>
);
const check = (
  <svg className="h-3.5 w-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24" aria-hidden="true">
    <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
  </svg>
);
const star =
  "M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z";

export default async function HomePage() {
  const [villas, reviews, summary] = await Promise.all([getActiveVillas(), getReviews(), getReviewSummary()]);
  const areas = buildAreas(villas);
  const areaNames = Object.values(areas).map((area) => area.name);
  const phrase = areaPhrase(areaNames);
  const villaCount = villas.length;

  const topVillas = [...villas]
    .sort((a, b) => b.rating - a.rating || b.reviewCount - a.reviewCount || b.createdAt.localeCompare(a.createdAt))
    .slice(0, 6);
  const testimonials = reviews.filter((review) => review.comment).slice(0, 6);
  const locations = [...new Set(villas.map((villa) => villa.location).filter((location) => location.trim() !== ""))]
    .sort((a, b) => a.localeCompare(b, "id", { sensitivity: "base" }))
    .map((location) => [location, areaOf(location)] as [string, string]);

  // Kategori: kawasan berfoto (AREA_INFO) yang punya villa aktif, lalu satu untuk semua villa
  const tiles = [
    ...Object.entries(areas)
      .filter(([key]) => key in AREA_INFO)
      .map(([key, area]) => ({ name: area.name, note: `${area.total} villa`, url: area.url, photo: AREA_INFO[key][0], alt: AREA_INFO[key][1] })),
    { name: "Semua villa", note: `${villaCount} villa di ${phrase}`, url: "/villas", photo: "1520250497591-112f2f40a3f4", alt: "Kolam renang villa dengan gazebo beratap jerami" },
  ];
  const bento = tiles.length === 4;
  const sortedAreaNames = [...areaNames].sort((a, b) => a.localeCompare(b, "id"));

  return (
    <>
      {/* Pembuka: foto dengan kolom cari */}
      <section className="px-4 pt-6 sm:px-6 lg:px-8">
        <div className="relative isolate mx-auto max-w-7xl overflow-hidden rounded-[28px] bg-palm-900">
          <img
            src={unsplash("1586611292717-f828b167408c", 1600, 900)}
            srcSet={`${unsplash("1586611292717-f828b167408c", 800, 900)} 800w, ${unsplash("1586611292717-f828b167408c", 1200, 800)} 1200w, ${unsplash("1586611292717-f828b167408c", 1600, 900)} 1600w, ${unsplash("1586611292717-f828b167408c", 2000, 1100)} 2000w`}
            sizes="(min-width: 1280px) 1216px, 100vw"
            alt="Kolam renang tanpa tepi menghadap laut dengan kursi santai"
            className="absolute inset-0 -z-10 h-full w-full -scale-x-100 object-cover"
            fetchPriority="high"
          />
          {/* HP: gelap agar teks putih terbaca. Layar lebar: terang di kanan, tempat teks gelap. */}
          <div className="absolute inset-0 -z-10 bg-palm-950/45 lg:bg-transparent lg:bg-linear-to-l lg:from-sand-50/80 lg:via-sand-50/25 lg:to-sand-50/0" />

          <div className="grid lg:min-h-[min(38rem,calc(100svh-7rem))] lg:grid-cols-2">
            <div className="hidden lg:block" aria-hidden="true" />
            <div className="flex flex-col justify-center px-6 pb-8 pt-14 sm:px-10 lg:pb-36 lg:pr-14 lg:pt-16">
              <p className="text-sm text-sand-100/90 lg:text-palm-900/60" data-intro="" style={{ "--intro": "80ms" } as React.CSSProperties}>
                Villa privat pilihan di Pulau Dewata
              </p>
              <h1
                className="mt-3 text-4xl font-bold uppercase leading-[1.05] tracking-tight text-balance text-white sm:text-5xl lg:text-palm-950"
                data-intro="mist"
                style={{ "--intro": "160ms" } as React.CSSProperties}
              >
                Sewa villa privat di Bali
              </h1>
              <p className="mt-5 max-w-md leading-relaxed text-sand-100/90 lg:text-palm-900/70" data-intro="" style={{ "--intro": "300ms" } as React.CSSProperties}>
                Pilih menurut kawasan, harga, dan rating, lalu pesan tanpa akun. Total biaya terlihat sebelum Anda memesan.
              </p>
            </div>
          </div>

          <HeroSearch locations={locations} prices={PRICE_LABELS} ratings={RATING_LABELS} />
        </div>
      </section>

      {villaCount > 0 && (
        <section className="mx-auto mt-6 grid max-w-7xl gap-4 px-4 sm:px-6 md:grid-cols-3 lg:px-8" aria-label="Bali Villa dalam angka">
          <div className="flex items-center gap-5 rounded-[20px] border border-sand-200 bg-white p-3 pr-6" data-reveal="">
            <img src={unsplash("1520250497591-112f2f40a3f4", 240, 200)} alt="" className="h-20 w-24 shrink-0 rounded-2xl object-cover" loading="lazy" />
            <div>
              <p className="text-xs text-palm-900/55">Villa aktif</p>
              <p className="text-3xl font-semibold text-palm-950">{villaCount}</p>
              <p className="text-sm text-palm-900/60">siap dipesan sekarang</p>
            </div>
          </div>
          <div className="flex items-center gap-5 rounded-[20px] border border-sand-200 bg-white p-3 pr-6" data-reveal="">
            <img src={unsplash("1555400038-63f5ba517a47", 240, 200)} alt="" className="h-20 w-24 shrink-0 rounded-2xl object-cover" loading="lazy" />
            <div>
              <p className="text-xs text-palm-900/55">Kawasan</p>
              <p className="text-3xl font-semibold text-palm-950">{areaNames.length}</p>
              <p className="text-sm text-palm-900/60">{areaNames.length <= 3 ? sortedAreaNames.join(", ") : "di seluruh Bali"}</p>
            </div>
          </div>
          {summary.average !== null && (
            <div className="flex items-center gap-5 rounded-[20px] border border-sand-200 bg-white p-3 pr-6" data-reveal="">
              <span className="flex h-20 w-24 shrink-0 items-center justify-center rounded-2xl bg-clay-50">
                <svg className="h-9 w-9 text-clay-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                  <path d={star} />
                </svg>
              </span>
              <div>
                <p className="text-xs text-palm-900/55">Rating rata-rata</p>
                <p className="text-3xl font-semibold text-palm-950">{formatRating(summary.average)}</p>
                <p className="text-sm text-palm-900/60">dari {summary.count} ulasan tamu</p>
              </div>
            </div>
          )}
        </section>
      )}

      {/* Alasan memilih */}
      <section className="relative isolate mx-auto mt-24 max-w-7xl overflow-hidden px-4 py-10 sm:px-6 lg:px-8">
        <img
          src={unsplash("1615880484746-a134be9a6ecf", 1600, 900)}
          alt=""
          aria-hidden="true"
          loading="lazy"
          className="absolute inset-0 -z-10 h-full w-full object-cover opacity-[0.09] grayscale [mask-image:radial-gradient(ellipse_at_center,black_35%,transparent_72%)]"
        />
        <h2 className={heading} data-reveal="mist">
          Kenapa memilih <span className="font-semibold">Bali Villa?</span>
        </h2>
        <div className="mt-14 grid gap-10 md:grid-cols-2 md:gap-x-16 md:gap-y-12">
          {REASONS.map(([title, text], index) => (
            <div
              key={title}
              className={`flex gap-5 ${index === REASONS.length - 1 ? "md:col-span-2 md:mx-auto md:w-1/2" : ""} ${index === 1 ? "md:mt-16" : ""}`}
              data-reveal=""
            >
              <span className="text-7xl font-extralight leading-none text-palm-900/25" aria-hidden="true">
                {index + 1}
              </span>
              <div className="pt-2">
                <h3 className="font-semibold text-palm-950">{title}</h3>
                <p className="mt-2 max-w-xs text-sm leading-relaxed text-palm-900/70">{text}</p>
              </div>
            </div>
          ))}
        </div>
      </section>

      {villaCount > 0 && (
        <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
          <h2 className={heading} data-reveal="mist">
            Kawasan <span className="font-semibold">villa kami</span>
          </h2>
          <div className={`mt-12 grid gap-4 ${bento ? "md:h-[32rem] md:grid-cols-3 md:grid-rows-2" : mdCols(tiles.length)}`}>
            {tiles.map((tile, index) => (
              <Link
                key={tile.name}
                href={tile.url}
                className={`group relative isolate flex min-h-[15rem] flex-col justify-end overflow-hidden rounded-[20px] bg-palm-900 p-6 text-white ${bento ? TILE_PLACE[index] : "md:min-h-[20rem]"}`}
                data-reveal=""
              >
                <img src={unsplash(tile.photo, 900, 900)} alt={tile.alt} loading="lazy" className="absolute inset-0 -z-10 h-full w-full object-cover transition duration-700 group-hover:scale-105" />
                <div className="absolute inset-0 -z-10 bg-linear-to-t from-palm-950/75 via-palm-950/10 to-transparent" />
                <span className="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/85 text-palm-950 transition group-hover:bg-white">{upRight}</span>
                <span className="text-2xl font-semibold">{tile.name}</span>
                <span className="mt-1 text-sm text-sand-100/85">{tile.note}</span>
              </Link>
            ))}
          </div>
        </section>
      )}

      {/* Ajakan */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal="">
          <img src={unsplash("1571003123894-1f0594d2b5d9", 1600, 700)} alt="" loading="lazy" className="absolute inset-0 -z-10 h-full w-full object-cover" />
          <div className="absolute inset-0 -z-10 bg-palm-950/20" />
          <div className="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 className="text-2xl font-semibold text-palm-950">Masih menimbang?</h2>
            <p className="mt-3 text-sm leading-relaxed text-palm-900/70">Tanyakan dulu soal tanggal, kapasitas, atau jarak ke pantai. Tim kami di Ubud membalas lewat WhatsApp.</p>
            <div className="mt-6 flex flex-wrap justify-center gap-3">
              <Link href="/villas" className="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900">
                Lihat villa
              </Link>
              <a href={WA_LINK} target="_blank" rel="noopener" className="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">
                Chat WhatsApp
              </a>
            </div>
          </div>
        </div>
      </section>

      {topVillas.length > 0 && (
        <section className="mt-24">
          <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 className={heading} data-reveal="mist">
              Villa <span className="font-semibold">pilihan</span>
            </h2>
            <Carousel label="Villa pilihan" prevLabel="Villa sebelumnya" nextLabel="Villa berikutnya">
              {topVillas.map((villa) => (
                <VillaCard key={villa.id} villa={villa} className="w-[18.5rem] shrink-0 snap-start sm:w-[22rem]" />
              ))}
            </Carousel>
          </div>
        </section>
      )}

      {/* Kami urus perjalanan Anda */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 className={heading} data-reveal="mist">
          Kami <span className="font-semibold">urus perjalanan Anda</span>
        </h2>
        <div className="mt-12 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
          <div className="overflow-hidden rounded-[28px] bg-sand-200" data-reveal="">
            <img src={unsplash("1615880484746-a134be9a6ecf", 1200, 900)} alt="Teras kayu villa yang menghadap hutan saat matahari terbit" loading="lazy" className="aspect-[4/3] w-full object-cover" />
          </div>
          <ul role="list" className="space-y-7">
            {CARE.map(([title, text]) => (
              <li key={title} className="flex gap-4" data-reveal="">
                <span className="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-palm-900/25 text-palm-800">{check}</span>
                <p className="text-[15px] leading-relaxed text-palm-900/70">
                  <span className="block font-semibold text-palm-950">{title}</span>
                  {text}
                </p>
              </li>
            ))}
          </ul>
        </div>
      </section>

      {/* Tentang kami */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal="">
          <img src={unsplash("1531662439848-a7ed93c51468", 1600, 700)} alt="" loading="lazy" className="absolute inset-0 -z-10 h-full w-full object-cover" />
          <div className="absolute inset-0 -z-10 bg-palm-950/15" />
          <div className="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 className="text-2xl font-semibold text-palm-950">Tentang kami</h2>
            <p className="mt-3 text-sm leading-relaxed text-palm-900/70">Sejak 2018 kami memilih sendiri villa privat di {phrase}, dan membuat cara memesannya sesederhana mungkin.</p>
            <Link href="/about" className="mt-6 inline-flex items-center rounded-full bg-palm-950 px-6 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">
              Baca selengkapnya
            </Link>
          </div>
        </div>
      </section>

      {/* Galeri */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 className={heading} data-reveal="mist">
          Galeri <span className="font-semibold">Bali</span>
        </h2>
        {/* Layar lebar: satu foto tinggi di kiri, empat foto di kanan; foto terakhir membawa tautan ke semua villa */}
        <div className="mt-12 grid grid-cols-2 gap-4 md:h-[30rem] md:grid-cols-4 md:grid-rows-2">
          {GALLERY.map(([photo, alt, caption], index) => (
            <figure key={photo} className={`relative isolate overflow-hidden rounded-[20px] bg-sand-200 ${GALLERY_PLACE[index]}`} data-reveal="">
              <img src={unsplash(photo, 900, 700)} alt={alt} loading="lazy" className="absolute inset-0 -z-10 h-full w-full object-cover" />
              {index === GALLERY.length - 1 ? (
                <>
                  <div className="absolute inset-0 -z-10 bg-palm-950/35" />
                  <Link href="/villas" className="flex h-full flex-col items-center justify-center p-4 text-center text-white">
                    <span className="text-lg font-semibold uppercase tracking-wide sm:text-xl">Lihat semua villa</span>
                    <span className="mt-3 rounded-full bg-white/90 px-5 py-2 text-xs font-semibold text-palm-950">{villaCount} villa</span>
                  </Link>
                </>
              ) : (
                caption && <figcaption className="absolute bottom-3 left-3 rounded-full bg-white/85 px-3 py-1 text-xs font-semibold text-palm-950">{caption}</figcaption>
              )}
            </figure>
          ))}
        </div>
      </section>

      {testimonials.length > 0 && (
        <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
          <h2 className={heading} data-reveal="mist">
            Kata <span className="font-semibold">tamu kami</span>
          </h2>
          <p className="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal="">
            Ulasan dari tamu yang sudah menginap di villa kami.
          </p>
          <Carousel label="Ulasan tamu" prevLabel="Ulasan sebelumnya" nextLabel="Ulasan berikutnya">
            {testimonials.map((review) => (
              <figure key={review.id} className="flex w-[18rem] shrink-0 snap-center flex-col items-center rounded-[20px] border border-sand-200 bg-white p-7 text-center sm:w-[22rem]">
                <span className="flex h-12 w-12 items-center justify-center rounded-full bg-palm-100 text-base font-semibold text-palm-800" aria-hidden="true">
                  {review.reviewer.charAt(0).toUpperCase()}
                </span>
                <figcaption className="mt-3">
                  <span className="block text-sm font-semibold text-palm-950">{review.reviewer}</span>
                  {review.villaName && <span className="block text-xs text-palm-900/55">{review.villaName}</span>}
                </figcaption>
                <blockquote className="mt-4 line-clamp-5 flex-1 text-sm leading-relaxed text-palm-900/75">“{review.comment}”</blockquote>
                <p className="mt-5 rounded-full bg-sand-100 px-3 py-1 text-xs font-semibold text-palm-950">Rating {review.rating}/5</p>
              </figure>
            ))}
          </Carousel>
        </section>
      )}

      {/* Hubungi kami */}
      <section id="hubungi" className="mx-auto mt-24 max-w-7xl scroll-mt-24 px-4 sm:px-6 lg:px-8">
        <div className="grid overflow-hidden rounded-[28px] bg-sand-100 lg:grid-cols-2">
          <div className="p-6 sm:p-10 lg:p-14">
            <h2 className="text-3xl font-semibold tracking-tight text-palm-950">Hubungi kami</h2>
            <p className="mt-3 max-w-md text-sm leading-relaxed text-palm-900/70">Ada pertanyaan sebelum memesan? Tulis di sini, kami balas lewat email dalam satu hari kerja.</p>
            {/* TODO tahap 3: kirim ke Server Action (simpan ke contact_messages) */}
            <form className="mt-8 space-y-5" aria-describedby="hubungi-catatan">
              <div>
                <label htmlFor="k-name" className="mb-1.5 block text-xs font-semibold text-palm-950">
                  Nama <span className="text-clay-600" aria-hidden="true">*</span>
                </label>
                <input id="k-name" name="name" type="text" maxLength={100} autoComplete="name" required placeholder="Nama lengkap" className={field} />
              </div>
              <div>
                <label htmlFor="k-email" className="mb-1.5 block text-xs font-semibold text-palm-950">
                  Email <span className="text-clay-600" aria-hidden="true">*</span>
                </label>
                <input id="k-email" name="email" type="email" maxLength={150} autoComplete="email" required placeholder="nama@email.com" className={field} />
              </div>
              <div>
                <label htmlFor="k-message" className="mb-1.5 block text-xs font-semibold text-palm-950">
                  Pesan <span className="text-clay-600" aria-hidden="true">*</span>
                </label>
                <textarea id="k-message" name="message" rows={5} minLength={10} maxLength={3000} required placeholder="Tulis pertanyaan Anda" className={field} />
              </div>
              <button type="submit" disabled className="inline-flex items-center justify-center rounded-full bg-palm-950 px-8 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black disabled:opacity-60">
                Kirim pesan
              </button>
              <p id="hubungi-catatan" className="text-xs text-palm-900/55">
                Pengiriman pesan dari versi baru ini belum aktif. Sementara itu, hubungi kami lewat{" "}
                <a href={WA_LINK} target="_blank" rel="noopener" className="font-semibold text-palm-800 underline underline-offset-4">
                  WhatsApp
                </a>
                .
              </p>
            </form>
          </div>
          <div className="relative min-h-[16rem] lg:min-h-full">
            <img src={unsplash("1583037189850-1921ae7c6c22", 1000, 1200)} alt="Kolam renang di antara pohon kelapa" loading="lazy" className="absolute inset-0 h-full w-full object-cover" />
          </div>
        </div>
      </section>
    </>
  );
}
