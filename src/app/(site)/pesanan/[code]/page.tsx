import { PageTransition } from "@/components/page-transition";
import type { Metadata } from "next";
import Link from "next/link";
import { notFound, redirect } from "next/navigation";
import { Suspense } from "react";
import { cancelBooking } from "@/app/actions/bookings";
import { CancelBooking, CopyCode } from "@/components/booking-actions";
import { StatusBadge } from "@/components/status-badge";
import { CANCELLABLE } from "@/lib/booking";
import { canOpenBooking } from "@/lib/booking-access";
import { getBooking } from "@/lib/bookings-data";
import { formatDateTime, formatStayDate, rupiah } from "@/lib/format";

export const metadata: Metadata = { title: "Detail Pesanan", robots: { index: false, follow: false } };

// Pesanan tamu: hanya bisa dibuka oleh browser yang membuatnya atau yang sudah lewat Cek Pesanan
// (cookie akses, lihat lib/booking-access.ts). Membaca cookie, jadi disusun saat halaman dibuka.
export default function BookingPage({ params }: PageProps<"/pesanan/[code]">) {
  return (
    <PageTransition>
      <Suspense fallback={<BookingFallback />}>{params.then(({ code }) => <BookingView code={decodeURIComponent(code).toUpperCase()} />)}</Suspense>
    </PageTransition>
  );
}

function BookingFallback() {
  return (
    <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" aria-busy="true">
      <div className="h-10 w-2/3 animate-pulse rounded-2xl bg-sand-200" />
      <div className="mt-8 h-36 animate-pulse rounded-[20px] bg-sand-100" />
      <div className="mt-8 grid gap-6 lg:grid-cols-3">
        <div className="h-72 animate-pulse rounded-[20px] bg-sand-100 lg:col-span-2" />
        <div className="h-72 animate-pulse rounded-[20px] bg-sand-100" />
      </div>
    </section>
  );
}

const heading = "text-2xl font-semibold tracking-tight text-palm-950";
const linkClass = "font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800";

async function BookingView({ code }: { code: string }) {
  if (!(await canOpenBooking(code))) redirect(`/cek-pesanan?kode=${encodeURIComponent(code)}&info=akses`);
  const booking = await getBooking(code);
  if (!booking) notFound();

  const review = booking.review;
  const rows: [string, string][] = [
    ["Nama pemesan", booking.name || "Tamu"],
    ["Jumlah tamu", `${booking.guests} orang`],
    ["Durasi", `${booking.nights} malam`],
    ["Harga per malam", rupiah(booking.pricePerNight)],
  ];

  return (
    <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
      <Link href="/cek-pesanan" className="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900" data-reveal="fade">
        <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
          <path strokeLinecap="round" strokeLinejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        Cek pesanan lain
      </Link>

      <div className="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div data-reveal="">
          <p className="text-sm text-palm-900/55">Pesanan {booking.code}</p>
          <h1 className="mt-3 text-3xl font-bold uppercase leading-[1.05] tracking-tight text-palm-950 sm:text-5xl">{booking.villaName}</h1>
          <p className="mt-3 text-sm text-palm-900/65">{booking.villaLocation}</p>
        </div>
        <span className="inline-flex self-start sm:self-auto" data-reveal="zoom">
          <StatusBadge status={booking.status} className="px-4! py-1.5! text-sm!" />
        </span>
      </div>

      {booking.status === "confirmed" && (
        // Pesanan disetujui admin: centangnya tergambar lalu berdenyut
        <div className="mt-10 flex items-start gap-4 rounded-[20px] border border-palm-200 bg-palm-50 p-6" role="status" data-reveal="">
          <span className="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-palm-800 text-white">
            <span className="absolute inset-0 rounded-full bg-palm-500 opacity-0" data-ping="" aria-hidden="true" />
            <svg className="relative h-5 w-5" fill="none" stroke="currentColor" strokeWidth="2.5" viewBox="0 0 24 24" data-check-draw="" aria-hidden="true">
              <path strokeLinecap="round" strokeLinejoin="round" pathLength={1} d="M5 13l4 4L19 7" />
            </svg>
          </span>
          <div className="min-w-0">
            <h2 className="text-lg font-semibold text-palm-950">Pesanan Anda sudah diproses</h2>
            <p className="mt-1 text-sm leading-relaxed text-palm-900/70">Pesanan telah disetujui admin. Kami menantikan kedatangan Anda pada {formatStayDate(booking.checkIn, "long")}.</p>
          </div>
        </div>
      )}

      {/* Kode pesanan: satu-satunya kunci tamu untuk membuka pesanan ini lagi */}
      <div className="relative isolate mt-6 flex flex-col gap-5 overflow-hidden rounded-[20px] border border-clay-200 bg-clay-50 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8" data-reveal="" data-shine="">
        <div className="min-w-0">
          <p className="text-xs font-semibold text-palm-900/60">Kode pesanan Anda</p>
          <p className="mt-1.5 select-all text-3xl font-bold tracking-[0.12em] text-palm-950">{booking.code}</p>
          <p className="mt-2 max-w-xl text-sm leading-relaxed text-palm-900/70">
            Simpan kode ini. Untuk membuka pesanan lagi, masukkan kode ini dan email <span className="break-all font-semibold text-palm-950">{booking.email}</span> di menu Cek Pesanan.
          </p>
        </div>
        <CopyCode code={booking.code} />
      </div>

      <div className="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-3">
        <div className="space-y-6 lg:col-span-2">
          <dl className="grid grid-cols-2 gap-4" data-reveal="">
            {(
              [
                ["Check-in", booking.checkIn],
                ["Check-out", booking.checkOut],
              ] as const
            ).map(([label, date]) => (
              <div key={label} className="rounded-[20px] border border-sand-200 bg-white p-5 sm:p-6">
                <dt className="text-xs text-palm-900/55">{label}</dt>
                <dd className="mt-1 text-2xl font-semibold text-palm-950 sm:text-3xl">{formatStayDate(date)}</dd>
                <dd className="mt-0.5 text-sm text-palm-900/55">{formatStayDate(date, "weekday")}</dd>
              </div>
            ))}
          </dl>

          <div className="rounded-[20px] border border-sand-200 bg-white p-6" data-reveal="">
            <h2 className={heading}>Rincian menginap</h2>
            <dl className="mt-4 divide-y divide-sand-200 border-y border-sand-200 text-[15px]">
              {rows.map(([label, value]) => (
                <div key={label} className="flex justify-between gap-4 py-3.5">
                  <dt className="text-palm-900/60">{label}</dt>
                  <dd className="text-right font-semibold text-palm-950">{value}</dd>
                </div>
              ))}
            </dl>
            {booking.specialRequests && (
              <div className="mt-5">
                <p className="text-xs font-semibold text-palm-900/60">Permintaan khusus</p>
                <p className="mt-1.5 whitespace-pre-line text-[15px] leading-relaxed text-palm-900">{booking.specialRequests}</p>
              </div>
            )}
          </div>

          {review ? (
            <div className="rounded-[20px] border border-sand-200 bg-white p-6" data-reveal="">
              <div className="flex items-start justify-between gap-4">
                <h2 className={heading}>Ulasan Anda</h2>
                {booking.status === "completed" && (
                  <Link href={`/pesanan/${booking.code}/ulasan`} className={`py-1 text-sm ${linkClass}`}>
                    Edit ulasan
                  </Link>
                )}
              </div>
              <p className="mt-4 inline-flex rounded-full bg-sand-100 px-3 py-1 text-xs font-semibold text-palm-950">Rating {review.rating}/5</p>
              <p className="mt-3 max-w-2xl whitespace-pre-line text-[15px] leading-relaxed text-palm-900/80">{review.comment ?? "Tidak ada komentar"}</p>
              <p className="mt-3 text-xs text-palm-900/50">Dikirim {formatDateTime(review.createdAt)}</p>
            </div>
          ) : (
            booking.status === "completed" && (
              <div className="rounded-[20px] border border-sand-200 bg-white p-6" data-reveal="">
                <h2 className={heading}>Bagaimana pengalaman Anda?</h2>
                <p className="mt-2 max-w-xl text-[15px] leading-relaxed text-palm-900/70">Ulasan Anda tentang {booking.villaName} membantu calon tamu lain memilih dengan yakin.</p>
                <Link href={`/pesanan/${booking.code}/ulasan`} className="mt-6 inline-flex items-center rounded-full bg-palm-950 px-6 py-3 text-sm font-semibold text-sand-50 transition hover:bg-black">
                  Beri ulasan
                </Link>
              </div>
            )
          )}
        </div>

        {/* Ringkasan harga dan tindakan */}
        <aside>
          <div className="sticky top-24 rounded-[24px] border border-sand-200 bg-white p-6 shadow-soft" data-reveal="">
            <h2 className={heading}>Ringkasan harga</h2>
            <div className="mt-5 space-y-3 text-sm">
              <div className="flex justify-between gap-3 text-palm-900/70">
                <span>
                  {rupiah(booking.pricePerNight)} &times; {booking.nights} malam
                </span>
                <span className="font-semibold text-palm-950">{rupiah(booking.totalPrice)}</span>
              </div>
              <div className="flex items-baseline justify-between border-t border-sand-200 pt-3 text-palm-950">
                <span className="font-semibold">Total</span>
                <span className="text-2xl font-bold">{rupiah(booking.totalPrice)}</span>
              </div>
            </div>

            <div className="mt-6 space-y-1.5 border-t border-sand-200 pt-5 text-xs text-palm-900/60">
              <p>
                Kode pesanan: <span className="font-semibold text-palm-950">{booking.code}</span>
              </p>
              <p>
                Dibuat: <span className="font-semibold text-palm-950">{formatDateTime(booking.createdAt)}</span>
              </p>
            </div>

            <div className="mt-6 space-y-3">
              {CANCELLABLE.includes(booking.status) && <CancelBooking action={cancelBooking.bind(null, booking.code)} />}
              <Link href="/villas" className="inline-flex w-full items-center justify-center rounded-full border border-palm-900/20 bg-white px-6 py-3 text-sm font-semibold text-palm-950 transition hover:border-palm-900">
                Lihat villa lain
              </Link>
            </div>
          </div>
        </aside>
      </div>
    </section>
  );
}
