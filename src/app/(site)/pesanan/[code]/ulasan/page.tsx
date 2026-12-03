import { PageTransition } from "@/components/page-transition";
import type { Metadata } from "next";
import Link from "next/link";
import { notFound, redirect } from "next/navigation";
import { Suspense } from "react";
import { saveReview } from "@/app/actions/bookings";
import { ReviewForm } from "@/components/review-form";
import { canOpenBooking } from "@/lib/booking-access";
import { getBooking } from "@/lib/bookings-data";
import { rupiah } from "@/lib/format";
import { photoUrl } from "@/lib/photo";

export const metadata: Metadata = { title: "Ulasan", robots: { index: false, follow: false } };

// Ulasan untuk satu pesanan: form baru bila belum ada ulasan (hanya pesanan selesai), form edit bila sudah ada
export default function ReviewPage({ params }: PageProps<"/pesanan/[code]/ulasan">) {
  return (
    <PageTransition>
      <Suspense fallback={<div className="mx-auto h-[36rem] max-w-2xl animate-pulse px-4 py-16" aria-busy="true" />}>
        {params.then(({ code }) => (
          <ReviewView code={decodeURIComponent(code).toUpperCase()} />
        ))}
      </Suspense>
    </PageTransition>
  );
}

async function ReviewView({ code }: { code: string }) {
  if (!(await canOpenBooking(code))) redirect(`/cek-pesanan?kode=${encodeURIComponent(code)}&info=akses`);
  const booking = await getBooking(code);
  if (!booking) notFound();

  const isEdit = booking.review !== null;
  if (!isEdit && booking.status !== "completed") redirect(`/pesanan/${code}?info=belum-selesai`);
  if (!isEdit && !booking.villa) redirect(`/pesanan/${code}?info=villa-hilang`);

  const villa = booking.villa;
  const villaName = villa?.name ?? booking.villaName;
  const photo = photoUrl(villa?.imageUrl, 320);
  const bookingUrl = `/pesanan/${booking.code}`;

  return (
    <section className="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
      <Link href={bookingUrl} className="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900" data-reveal="fade">
        <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
          <path strokeLinecap="round" strokeLinejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke pesanan
      </Link>

      <h1 className="mt-6 text-4xl font-bold uppercase leading-none tracking-tight text-palm-950 sm:text-5xl" data-reveal="mist">
        {isEdit ? "Edit ulasan" : "Beri ulasan"}
      </h1>
      <p className="mt-4 text-[15px] leading-relaxed text-palm-900/70" data-reveal="">
        {isEdit ? "Perbarui penilaian Anda untuk " : "Bagikan pengalaman Anda menginap di "}
        {villaName}.
      </p>

      <div className="mt-8 flex items-center gap-5 rounded-[20px] border border-sand-200 bg-white p-3 pr-5" data-reveal="">
        {photo ? (
          <img src={photo} alt={villaName} decoding="async" className="aspect-[3/2] w-28 shrink-0 rounded-2xl object-cover" />
        ) : (
          <span className="aspect-[3/2] w-28 shrink-0 rounded-2xl bg-sand-200" aria-hidden="true" />
        )}
        <div className="min-w-0">
          <h2 className="truncate text-lg font-semibold uppercase tracking-wide text-palm-950">{villaName}</h2>
          <p className="text-sm text-palm-900/60">{villa?.location ?? booking.villaLocation}</p>
          <p className="mt-0.5 text-sm text-palm-900/60">{rupiah(villa?.pricePerNight ?? booking.pricePerNight)} / malam</p>
        </div>
      </div>

      <ReviewForm
        action={saveReview.bind(null, booking.code)}
        bookingUrl={bookingUrl}
        initial={{ rating: booking.review?.rating ?? 0, comment: booking.review?.comment ?? "" }}
        isEdit={isEdit}
      />
    </section>
  );
}
