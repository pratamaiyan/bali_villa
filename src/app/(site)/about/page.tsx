import { PageTransition } from "@/components/page-transition";
import type { Metadata } from "next";
import Link from "next/link";
import { Fragment } from "react";
import { Icon } from "@/components/icon";
import { getActiveVillas, getReviewSummary } from "@/lib/data";
import { areaPhrase, compactPrice, formatRating, rupiah } from "@/lib/format";
import { lgCols, mdCols } from "@/lib/grid";
import { unsplash } from "@/lib/photo";
import { AREA_INFO, buildAreas } from "@/lib/villa";

export const metadata: Metadata = { title: "Tentang Kami" };

// Gaya beranda: banner foto membulat, kartu angka, judul Manrope tipis-tebal, tombol kapsul.
// Angka-angkanya asli (villa aktif, kawasan, rata-rata ulasan, harga termurah), masing-masing
// disembunyikan bila belum ada datanya.

const HEADLINE = "Kami mengenal setiap villa yang kami tawarkan.";
const STORY =
  "Bali Villa lahir pada 2018 dari satu keyakinan: liburan yang tenang dimulai dari pemesanan yang tenang. Karena itu kami tidak menyembunyikan biaya, tidak mewajibkan akun, dan tidak menampilkan villa yang belum kami lihat sendiri.";
const STEPS = [
  ["Pilih villa", "Saring menurut lokasi, harga, dan rating, lalu periksa foto, fasilitas, dan ulasan di halaman tiap villa."],
  ["Pesan tanpa akun", "Isi nama, email, tanggal, dan jumlah tamu. Total biaya terlihat sebelum Anda memesan, dan kode pesanan langsung diberikan."],
  ["Terima konfirmasi", "Tim kami memeriksa pesanan Anda dan mengirim email begitu pesanan dikonfirmasi."],
  ["Atur lewat Cek Pesanan", "Cukup dengan email dan kode pesanan: lihat detail, batalkan bila rencana berubah, dan tulis ulasan setelah menginap."],
];

const heading = "text-3xl font-light tracking-tight text-palm-950 sm:text-4xl";
const card = "flex items-center gap-4 rounded-[20px] border border-sand-200 bg-white p-3 pr-5";
const tile = "flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl sm:w-24";
const star =
  "M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z";
const upRight = (
  <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
    <path strokeLinecap="round" strokeLinejoin="round" d="M7 17L17 7M9 7h8v8" />
  </svg>
);

export default async function AboutPage() {
  const [villas, summary] = await Promise.all([getActiveVillas(), getReviewSummary()]);
  const villaCount = villas.length;
  const minPrice = villas.length ? Math.min(...villas.map((villa) => villa.pricePerNight)) : null;
  const areas = buildAreas(villas);
  const areaEntries = Object.entries(areas);
  const names = areaEntries.map(([, area]) => area.name).sort((a, b) => a.localeCompare(b, "id"));
  const areaCards = areaEntries.filter(([key]) => key in AREA_INFO);
  const otherAreas = areaEntries.filter(([key]) => !(key in AREA_INFO)).map(([, area]) => area);
  const compact = minPrice !== null ? compactPrice(minPrice) : null;
  const statCount = Number(villaCount > 0) + Number(areaEntries.length > 0) + Number(summary.average !== null) + Number(minPrice !== null);

  return (
    <PageTransition>
      {/* Pembuka: banner foto seperti beranda */}
      <section className="px-4 pt-6 sm:px-6 lg:px-8">
        <div className="relative isolate mx-auto flex min-h-[30rem] max-w-7xl items-end overflow-hidden rounded-[28px] bg-palm-900 lg:min-h-[34rem]">
          <img
            src={unsplash("1615880484746-a134be9a6ecf", 1600, 900)}
            srcSet={`${unsplash("1615880484746-a134be9a6ecf", 800, 900)} 800w, ${unsplash("1615880484746-a134be9a6ecf", 1600, 900)} 1600w, ${unsplash("1615880484746-a134be9a6ecf", 2000, 1100)} 2000w`}
            sizes="(min-width: 1280px) 1216px, 100vw"
            alt="Teras kayu sebuah villa yang menghadap hutan saat matahari terbit"
            className="absolute inset-0 -z-10 h-full w-full object-cover"
            fetchPriority="high"
            data-kenburns="soft"
          />
          <div className="absolute inset-0 -z-10 bg-linear-to-t from-palm-950/85 via-palm-950/35 to-palm-950/5" />

          <div className="w-full max-w-3xl px-6 pb-10 pt-24 sm:px-10 sm:pb-12">
            <p className="text-sm text-sand-100/85" data-intro="" style={{ "--intro": "60ms" } as React.CSSProperties}>
              Tentang Bali Villa
            </p>
            <h1 className="mt-3 text-3xl font-bold uppercase leading-[1.08] tracking-tight text-balance text-white sm:text-5xl">
              {HEADLINE.split(" ").map((word, index) => (
                <span key={index}>
                  <span className="hero-word" data-intro="mist" style={{ "--intro": `${140 + index * 55}ms` } as React.CSSProperties}>
                    {word}
                  </span>{" "}
                </span>
              ))}
            </h1>
            <p className="mt-5 max-w-xl leading-relaxed text-sand-100/85" data-intro="" style={{ "--intro": "560ms" } as React.CSSProperties}>
              Sejak 2018 kami memilih sendiri villa privat di {areaPhrase(names)}, lalu membuat cara memesannya sesederhana mungkin: tanpa akun, dengan total biaya yang terlihat sebelum Anda memesan.
            </p>
            <dl className="mt-7 flex flex-wrap gap-2" data-intro="" style={{ "--intro": "680ms" } as React.CSSProperties}>
              <div className="flex items-center gap-1.5 rounded-full bg-white/85 px-4 py-1.5 text-xs text-palm-950 backdrop-blur-sm">
                <dt className="text-palm-900/60">Berdiri</dt>
                <dd className="font-semibold">2018</dd>
              </div>
              <div className="flex items-center gap-1.5 rounded-full bg-white/85 px-4 py-1.5 text-xs text-palm-950 backdrop-blur-sm">
                <dt className="text-palm-900/60">Kantor</dt>
                <dd className="font-semibold">Ubud, Bali</dd>
              </div>
            </dl>
          </div>
        </div>
      </section>

      {statCount > 0 && (
        // Angka asli dari database; pembaca layar hanya membaca nilai akhirnya
        <section className="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Bali Villa dalam angka">
          <dl className={`grid gap-4 md:grid-cols-2 ${lgCols(statCount)}`}>
            {villaCount > 0 && (
              <div className={card} data-reveal="">
                <span className={tile}>
                  <img src={unsplash("1520250497591-112f2f40a3f4", 240, 200)} alt="" className="h-full w-full object-cover" loading="lazy" />
                </span>
                <div className="min-w-0">
                  <dt className="text-xs text-palm-900/55">Villa di katalog</dt>
                  <dd>
                    <span className="block text-3xl font-semibold text-palm-950">
                      <span data-count="" aria-hidden="true">{villaCount}</span>
                      <span className="sr-only">{villaCount}</span>
                    </span>
                    <span className="block text-sm text-palm-900/60">siap dipesan sekarang</span>
                  </dd>
                </div>
              </div>
            )}
            {areaEntries.length > 0 && (
              <div className={card} data-reveal="">
                <span className={tile}>
                  <img src={unsplash("1555400038-63f5ba517a47", 240, 200)} alt="" className="h-full w-full object-cover" loading="lazy" />
                </span>
                <div className="min-w-0">
                  <dt className="text-xs text-palm-900/55">Kawasan</dt>
                  <dd>
                    <span className="block text-3xl font-semibold text-palm-950">
                      <span data-count="" aria-hidden="true">{areaEntries.length}</span>
                      <span className="sr-only">{areaEntries.length}</span>
                    </span>
                    <span className="block text-sm text-palm-900/60">{areaEntries.length <= 4 ? names.join(", ") : "di seluruh Bali"}</span>
                  </dd>
                </div>
              </div>
            )}
            {summary.average !== null && (
              <div className={card} data-reveal="">
                <span className={`${tile} bg-clay-50`}>
                  <svg className="h-9 w-9 text-clay-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d={star} />
                  </svg>
                </span>
                <div className="min-w-0">
                  <dt className="text-xs text-palm-900/55">Rating rata-rata</dt>
                  <dd>
                    <span className="block text-3xl font-semibold text-palm-950">{formatRating(summary.average)}</span>
                    <span className="block text-sm text-palm-900/60">dari {summary.count} ulasan tamu yang sudah menginap</span>
                  </dd>
                </div>
              </div>
            )}
            {minPrice !== null && (
              <div className={card} data-reveal="">
                <span className={`${tile} bg-sand-100`}>
                  <Icon name="wallet" className="h-8 w-8" />
                </span>
                <div className="min-w-0">
                  <dt className="text-xs text-palm-900/55">Harga mulai</dt>
                  <dd>
                    {/* Di HP kolomnya sempit: harga ditulis ringkas ("400 rb") bila nilainya tetap persis */}
                    <span className="block text-3xl font-semibold text-palm-950">
                      {compact ? (
                        <>
                          <span className="whitespace-nowrap sm:hidden">
                            <span className="text-xl">Rp</span> {compact.value} <span className="text-xl">{compact.unit}</span>
                          </span>
                          <span className="hidden whitespace-nowrap text-2xl sm:inline">{rupiah(minPrice)}</span>
                        </>
                      ) : (
                        <span className="text-2xl">{rupiah(minPrice)}</span>
                      )}
                    </span>
                    <span className="block text-sm text-palm-900/60">per villa per malam</span>
                  </dd>
                </div>
              </div>
            )}
          </dl>
        </section>
      )}

      {/* Kisah */}
      <section className="mx-auto mt-24 max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 className={heading} data-reveal="mist">
          Kisah <span className="font-semibold">kami</span>
        </h2>
        {/* Tiap kata menebal saat discroll (data-read, lihat globals.css) */}
        <p className="mt-8 text-2xl font-light leading-[1.45] tracking-tight text-palm-950 sm:text-3xl sm:leading-[1.45]" data-read="">
          {/* Spasi di luar <span>: span-nya inline-block saat animasi aktif, dan spasi di ujungnya akan hilang */}
          {STORY.split(" ").map((word, index) => (
            <Fragment key={index}>
              <span>{word}</span>{" "}
            </Fragment>
          ))}
        </p>
        <div className="mt-12 grid gap-6 text-left text-[15px] leading-relaxed text-palm-900/70 md:grid-cols-2 md:gap-10" data-reveal="">
          <p>
            Kami memulai sebagai tim kecil dengan 10 villa. Sejak awal aturannya sama: villa baru masuk katalog setelah kami datangi dan nilai sendiri, dan informasi di halamannya harus sesuai dengan yang Anda temui saat tiba.
          </p>
          <p>Katalog kami terus bertambah, tetapi misinya tetap sama: memastikan setiap tamu mendapatkan villa yang tepat, dengan layanan yang hangat dari pemesanan sampai check-out.</p>
        </div>
      </section>

      {areaEntries.length > 0 && (
        <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
          <h2 className={`${heading} text-center`} data-reveal="mist">
            Di mana <span className="font-semibold">villa kami berada</span>
          </h2>
          <p className="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal="">
            Setiap kawasan punya suasananya sendiri. Pilih yang paling cocok dengan rencana Anda.
          </p>

          {areaCards.length > 0 && (
            <div className={`mt-12 grid grid-cols-1 gap-4 ${mdCols(areaCards.length)}`}>
              {areaCards.map(([key, area]) => {
                const [photo, alt, text] = AREA_INFO[key];
                return (
                  <Link
                    key={key}
                    href={area.url}
                    className="group relative isolate flex min-h-[22rem] flex-col justify-end overflow-hidden rounded-[20px] bg-palm-900 p-6 text-white md:min-h-[28rem]"
                    data-reveal=""
                  >
                    <img src={unsplash(photo, 900, 1100)} alt={alt} loading="lazy" className="absolute inset-0 -z-10 h-full w-full object-cover transition duration-700 group-hover:scale-105" />
                    <div className="absolute inset-0 -z-10 bg-linear-to-t from-palm-950/85 via-palm-950/25 to-transparent" />
                    <span className="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/85 text-palm-950 transition group-hover:bg-white">{upRight}</span>
                    <span className="text-sm text-sand-100/85">{area.total} villa</span>
                    <h3 className="mt-1 text-2xl font-semibold">{area.name}</h3>
                    <p className="mt-2 max-w-xs text-sm leading-relaxed text-sand-100/85">{text}</p>
                    <span className="mt-5 inline-flex w-fit items-center rounded-full bg-white/90 px-4 py-2 text-xs font-semibold text-palm-950">Lihat villa di {area.name}</span>
                  </Link>
                );
              })}
            </div>
          )}

          {otherAreas.length > 0 && (
            <p className={`text-center text-sm text-palm-900/70 ${areaCards.length ? "mt-8" : "mt-10"}`} data-reveal="">
              {areaCards.length ? "Villa juga tersedia di " : "Villa kami tersedia di "}
              {otherAreas.map((area, index) => (
                <span key={area.name}>
                  {index > 0 && (index === otherAreas.length - 1 ? (otherAreas.length > 2 ? ", dan " : " dan ") : ", ")}
                  <Link href={area.url} className="font-semibold text-palm-800 underline-offset-4 hover:text-palm-950 hover:underline">
                    {area.name}
                  </Link>{" "}
                  ({area.total} villa)
                </span>
              ))}
              .
            </p>
          )}
        </section>
      )}

      {/* Cara kerja: urutan langkah, jadi angka besar memang bermakna */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="rounded-[28px] bg-palm-950 px-6 py-14 text-sand-100 sm:px-10 lg:px-14 lg:py-16">
          <div className="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <h2 className="max-w-md text-3xl font-light leading-tight tracking-tight text-white sm:text-4xl" data-reveal="mist">
              Empat langkah, <span className="font-semibold">tanpa akun dan tanpa kejutan.</span>
            </h2>
            <Link href="/cek-pesanan" className="inline-flex w-fit items-center rounded-full border border-white/25 px-5 py-2.5 text-xs font-semibold text-white transition hover:border-white" data-reveal="fade">
              Sudah memesan? Cek pesanan Anda
            </Link>
          </div>
          <ol role="list" className="mt-12 grid gap-x-10 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            {STEPS.map(([title, text], index) => (
              <li key={title} className="flex gap-4" data-reveal="">
                <span className="text-6xl font-extralight leading-none text-palm-300/60" aria-hidden="true">
                  {index + 1}
                </span>
                <div className="pt-1">
                  <h3 className="font-semibold text-white">{title}</h3>
                  <p className="mt-2 text-sm leading-relaxed text-sand-200/70">{text}</p>
                </div>
              </li>
            ))}
          </ol>
        </div>
      </section>

      {/* Ajakan: panel kaca di atas foto, seperti banner beranda */}
      <section className="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal="">
          <img src={unsplash("1571003123894-1f0594d2b5d9", 1600, 700)} alt="" loading="lazy" className="absolute inset-0 -z-10 h-full w-full object-cover" />
          <div className="absolute inset-0 -z-10 bg-palm-950/20" />
          <div className="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 className="text-2xl font-semibold text-palm-950">Siap menemukan villa impian Anda?</h2>
            <p className="mt-3 text-sm leading-relaxed text-palm-900/70">Lihat villa yang tersedia, atau tanyakan dulu kepada kami bila masih ragu.</p>
            <div className="mt-6 flex flex-wrap justify-center gap-3">
              <Link href="/villas" className="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">
                Jelajahi villa
              </Link>
              <Link href="/contact" className="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900">
                Hubungi kami
              </Link>
            </div>
          </div>
        </div>
      </section>
    </PageTransition>
  );
}
