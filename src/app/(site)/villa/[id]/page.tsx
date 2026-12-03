import { PageTransition, VillaPhotoTransition } from "@/components/page-transition";
import { POLICY_OPTIONS } from "@/lib/admin/villa-form";
import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { BookingCard } from "@/components/booking-card";
import { Icon } from "@/components/icon";
import { VillaCard } from "@/components/villa-card";
import { VillaTabs } from "@/components/villa-tabs";
import { getActiveVilla, getActiveVillas, getReviews } from "@/lib/data";
import { compactPrice, formatDate, formatRating, rupiah } from "@/lib/format";
import { photoSrcset, photoUrl } from "@/lib/photo";
import { amenityIcon, rulesList } from "@/lib/villa";

// Halaman villa aktif disusun saat build; villa yang ditambahkan kemudian disusun saat pertama dibuka
export async function generateStaticParams() {
  const villas = await getActiveVillas();
  // Cache Components butuh minimal satu contoh; id 0 tidak pernah ada dan menghasilkan 404
  return villas.length ? villas.map((villa) => ({ id: String(villa.id) })) : [{ id: "0" }];
}

async function findVilla(id: string) {
  return /^\d+$/.test(id) ? getActiveVilla(Number(id)) : null;
}

export async function generateMetadata({ params }: PageProps<"/villa/[id]">): Promise<Metadata> {
  const villa = await findVilla((await params).id);
  return villa ? { title: villa.name } : { title: "Halaman tidak ditemukan" };
}

const heading = "text-2xl font-light tracking-tight text-palm-950 sm:text-3xl";

export default async function VillaPage({ params }: PageProps<"/villa/[id]">) {
  const villa = await findVilla((await params).id);
  // Villa nonaktif juga 404 (tanpa pratinjau admin, agar halaman ini tetap bisa disusun statis)
  if (!villa) notFound();

  const [villas, allReviews] = await Promise.all([getActiveVillas(), getReviews()]);
  const reviews = allReviews.filter((review) => review.villaId === villa.id);
  const hasRating = reviews.length > 0;
  const distribution = [5, 4, 3, 2, 1].map((score) => [score, reviews.filter((review) => review.rating === score).length] as const);
  const rules = rulesList(villa.rules);
  const storedPolicy = (villa.cancellationPolicy ?? "").trim();
  const policy = POLICY_OPTIONS[storedPolicy] ?? storedPolicy;
  // Villa lain: yang satu lokasi dulu, lalu rating tertinggi
  const related = villas
    .filter((other) => other.id !== villa.id)
    .sort((a, b) => Number(b.location === villa.location) - Number(a.location === villa.location) || b.rating - a.rating)
    .slice(0, 3);

  const sections: [string, string][] = [["tentang", "Tentang"]];
  if (villa.amenities.length) sections.push(["fasilitas", "Fasilitas"]);
  if (rules.length || policy) sections.push(["peraturan", "Peraturan"]);
  sections.push(["ulasan", "Ulasan"]);

  const compact = compactPrice(villa.pricePerNight);
  const facts: [value: string | number, label: string, icon: string, compact: string | null][] = [
    [villa.bedrooms, "Kamar tidur", "bedroom", null],
    [villa.bathrooms, "Kamar mandi", "bath", null],
    [villa.capacity, "Tamu maksimal", "group", null],
    [rupiah(villa.pricePerNight), "Per malam", "wallet", compact ? `Rp ${compact.value} ${compact.unit}` : null],
  ];
  const heroSrc = photoUrl(villa.imageUrl, 1600);

  return (
    <PageTransition>
      <section className="mx-auto max-w-7xl px-4 pb-28 pt-6 sm:px-6 lg:px-8 lg:pb-16">
        <nav aria-label="Breadcrumb" className="flex items-center gap-2 text-sm text-palm-900/60" data-reveal="fade">
          <Link href="/" className="transition hover:text-palm-900">
            Beranda
          </Link>
          <span aria-hidden="true">/</span>
          <Link href="/villas" className="transition hover:text-palm-900">
            Villa
          </Link>
          <span aria-hidden="true">/</span>
          <span className="truncate font-medium text-palm-900">{villa.name}</span>
        </nav>

        {/* Foto utama */}
        <VillaPhotoTransition id={villa.id}>
          <div className="relative mt-5 overflow-hidden rounded-[28px] bg-palm-900" data-villa-photo={villa.id}>
            {heroSrc && (
              <img
                src={heroSrc}
                srcSet={photoSrcset(villa.imageUrl, [800, 1200, 1600, 2000])}
                sizes="(min-width: 1280px) 1216px, 100vw"
                alt={villa.name}
                fetchPriority="high"
                decoding="async"
                className="h-[22rem] w-full object-cover sm:h-[30rem] lg:h-[34rem]"
                data-kenburns="soft"
              />
            )}
            {!heroSrc && <div className="h-[22rem] sm:h-[30rem] lg:h-[34rem]" />}
            <div className="pointer-events-none absolute inset-0 bg-linear-to-t from-palm-950/80 via-palm-950/15 to-transparent" />

            <div className="absolute inset-x-0 bottom-0 p-5 sm:p-8 lg:p-10">
              <div className="flex flex-wrap items-center gap-2">
                <span className="rounded-full bg-white/85 px-3 py-1 text-xs font-semibold text-palm-950 backdrop-blur-sm">{villa.location}</span>
                <span className="inline-flex items-center gap-1.5 rounded-full bg-white/85 px-3 py-1 text-xs font-semibold text-palm-950 backdrop-blur-sm">
                  {hasRating ? `Rating ${formatRating(villa.rating)} dari ${villa.reviewCount} ulasan` : "Belum ada ulasan"}
                </span>
              </div>
              <h1 className="mt-4 max-w-4xl text-3xl font-bold uppercase leading-[1.05] tracking-tight text-balance text-white sm:text-5xl">{villa.name}</h1>
            </div>
          </div>
        </VillaPhotoTransition>

        {/* Fakta: kartu angka seperti di beranda */}
        <dl className="mt-5 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
          {facts.map(([value, label, icon, short]) => (
            <div key={label} className="flex items-center gap-2.5 rounded-[20px] border border-sand-200 bg-white p-2.5 sm:gap-4 sm:p-3 sm:pr-5" data-reveal="">
              <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-sand-100 sm:h-14 sm:w-14">
                <Icon name={icon} className="h-5 w-5 sm:h-6 sm:w-6" />
              </span>
              <div className="min-w-0">
                <dt className="text-xs text-palm-900/55">{label}</dt>
                <dd className="text-lg font-semibold leading-tight text-palm-950 sm:text-2xl">
                  {short ? (
                    <>
                      <span className="sm:hidden">{short}</span>
                      <span className="hidden sm:inline">{value}</span>
                    </>
                  ) : (
                    value
                  )}
                </dd>
              </div>
            </div>
          ))}
        </dl>

        <VillaTabs sections={sections} />

        <div className="mt-8 grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-10">
          <div className="min-w-0 space-y-14 lg:col-span-2" data-tab-content>
            <div id="tentang" className="scroll-mt-40">
              <h2 className={heading} data-reveal="mist">
                Tentang <span className="font-semibold">villa ini</span>
              </h2>
              <p className="mt-5 max-w-2xl whitespace-pre-line text-base leading-8 text-palm-900/75" data-reveal="">
                {villa.description}
              </p>
            </div>

            {villa.amenities.length > 0 && (
              <div id="fasilitas" className="scroll-mt-40">
                <h2 className={heading} data-reveal="mist">
                  <span className="font-semibold">Fasilitas</span>
                </h2>
                <ul role="list" className="mt-5 flex flex-wrap gap-2.5" data-reveal="">
                  {villa.amenities.map((amenity) => {
                    const icon = amenityIcon(amenity);
                    return (
                      <li key={amenity} className="inline-flex items-center gap-2.5 rounded-full border border-sand-200 bg-white py-2 pl-3 pr-4 text-sm text-palm-900">
                        {icon ? (
                          <Icon name={icon} className="h-5 w-5 opacity-75!" />
                        ) : (
                          <svg className="h-5 w-5 shrink-0 text-palm-900/60" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                          </svg>
                        )}
                        {amenity}
                      </li>
                    );
                  })}
                </ul>
              </div>
            )}

            {(rules.length > 0 || policy) && (
              <div id="peraturan" className="scroll-mt-40">
                <h2 className={heading} data-reveal="mist">
                  Sebelum <span className="font-semibold">Anda menginap</span>
                </h2>
                <div className="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                  {rules.length > 0 && (
                    <div className={`rounded-[20px] border border-sand-200 bg-white p-6 ${policy ? "" : "sm:col-span-2"}`} data-reveal="">
                      <h3 className="flex items-center gap-2.5 font-semibold text-palm-950">
                        <Icon name="file" className="h-5 w-5" /> Peraturan villa
                      </h3>
                      <ul className="mt-4 space-y-3 text-sm leading-relaxed text-palm-900/75">
                        {rules.map((rule) => (
                          <li key={rule} className="flex items-start gap-3">
                            <span className="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-clay-500" aria-hidden="true" />
                            <span>{rule}</span>
                          </li>
                        ))}
                      </ul>
                    </div>
                  )}
                  {policy && (
                    <div className={`rounded-[20px] border border-sand-200 bg-white p-6 ${rules.length ? "" : "sm:col-span-2"}`} data-reveal="">
                      <h3 className="flex items-center gap-2.5 font-semibold text-palm-950">
                        <Icon name="cancel-event" className="h-5 w-5" /> Kebijakan pembatalan
                      </h3>
                      <p className="mt-4 whitespace-pre-line text-sm leading-relaxed text-palm-900/75">{policy}</p>
                    </div>
                  )}
                </div>
              </div>
            )}

            <div id="ulasan" className="scroll-mt-40">
              <div className="flex flex-wrap items-end justify-between gap-4">
                <h2 className={heading} data-reveal="mist">
                  Kata <span className="font-semibold">para tamu</span>
                </h2>
                <Link
                  href="/cek-pesanan"
                  className="py-1 text-sm font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800"
                  data-reveal="fade"
                >
                  Sudah menginap? Tulis ulasan lewat Cek Pesanan
                </Link>
              </div>

              {hasRating ? (
                <>
                  <div className="mt-5 grid gap-6 rounded-[20px] border border-sand-200 bg-white p-6 sm:grid-cols-[auto_1fr] sm:items-center sm:gap-10" data-reveal="">
                    <div className="sm:px-4 sm:text-center">
                      <p className="text-6xl font-semibold leading-none tracking-tight text-palm-950">{formatRating(villa.rating)}</p>
                      <p className="mt-3 text-xs text-palm-900/55">dari 5 · {reviews.length} ulasan</p>
                    </div>
                    <div className="space-y-2">
                      {distribution.map(([score, count], index) => (
                        <div key={score} className="flex items-center gap-3 text-xs text-palm-900/70">
                          <span className="w-3 text-right font-semibold text-palm-950">{score}</span>
                          <div className="h-2 flex-1 overflow-hidden rounded-full bg-sand-100">
                            <div
                              className="h-full rounded-full bg-clay-400"
                              data-bar=""
                              style={{ width: `${Math.round((count / reviews.length) * 100)}%`, "--bar-i": index } as React.CSSProperties}
                            />
                          </div>
                          <span className="w-6 text-right tabular-nums">{count}</span>
                        </div>
                      ))}
                    </div>
                  </div>

                  <div className="mt-4 space-y-4">
                    {reviews.map((review) => (
                      <article key={review.id} className="rounded-[20px] border border-sand-200 bg-white p-5 sm:p-6" data-reveal="">
                        <div className="flex items-start justify-between gap-4">
                          <div className="flex items-center gap-3">
                            <span className="flex h-11 w-11 items-center justify-center rounded-full bg-palm-100 text-sm font-semibold text-palm-800" aria-hidden="true">
                              {review.reviewer.charAt(0).toUpperCase()}
                            </span>
                            <div>
                              <p className="text-sm font-semibold text-palm-950">{review.reviewer}</p>
                              <p className="text-xs text-palm-900/50">{formatDate(review.createdAt)}</p>
                            </div>
                          </div>
                          <span className="shrink-0 whitespace-nowrap rounded-full bg-sand-100 px-3 py-1 text-xs font-semibold text-palm-950">Rating {review.rating}/5</span>
                        </div>
                        {review.comment && <p className="mt-4 text-sm leading-relaxed text-palm-900/80">{review.comment}</p>}
                      </article>
                    ))}
                  </div>
                </>
              ) : (
                <div className="mt-5 rounded-[20px] border border-dashed border-sand-300 bg-white/70 p-10 text-center" data-reveal="">
                  <p className="text-lg font-semibold text-palm-950">Belum ada ulasan</p>
                  <p className="mt-1 text-sm text-palm-900/60">Tamu yang sudah menginap bisa menulis ulasan lewat Cek Pesanan.</p>
                </div>
              )}
            </div>
          </div>

          <BookingCard villaId={villa.id} pricePerNight={villa.pricePerNight} capacity={villa.capacity} />
        </div>

        {related.length > 0 && (
          <div className="mt-20">
            <div className="flex flex-wrap items-end justify-between gap-4">
              <h2 className={heading} data-reveal="mist">
                Villa <span className="font-semibold">lainnya</span>
              </h2>
              <Link
                href="/villas"
                className="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900"
                data-reveal="fade"
              >
                Lihat semua villa
              </Link>
            </div>
            <div className="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {related.map((other) => (
                <VillaCard key={other.id} villa={other} reveal />
              ))}
            </div>
          </div>
        )}
      </section>

    </PageTransition>
  );
}
