import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { updateBookingStatus } from "@/app/actions/admin";
import { BackLink, Loading, PageHeader } from "@/components/admin/parts";
import { StatusForm } from "@/components/admin/status-form";
import { StatusBadge } from "@/components/status-badge";
import { requireAdmin } from "@/lib/admin/auth";
import { getBookingById } from "@/lib/admin/data";
import { card, label, sectionTitle } from "@/lib/admin/ui";
import { formatDateTime, formatStayDate, rupiah } from "@/lib/format";

export const metadata: Metadata = { title: "Detail Booking" };

export default function BookingPage({ params }: PageProps<"/admin/booking/[id]">) {
  return (
    <Suspense fallback={<Loading />}>
      {params.then(({ id }) => (
        <Booking id={Number(id)} />
      ))}
    </Suspense>
  );
}

async function Booking({ id }: { id: number }) {
  await requireAdmin();
  const booking = Number.isSafeInteger(id) && id > 0 ? await getBookingById(id) : null;
  if (!booking) notFound();
  const price = Number(booking.price_per_night);
  const nights = booking.number_of_nights;

  return (
    <>
      <BackLink href="/admin/bookings">Kembali ke booking</BackLink>
      <PageHeader
        kicker={`Booking #${String(booking.id).padStart(4, "0")}`}
        title={booking.villa_name}
        description={booking.villa_location}
        action={<StatusBadge status={booking.status} className="px-4! py-1.5! text-sm!" />}
      />

      <div className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div className="space-y-6 lg:col-span-2">
          <div className={`${card} p-6`}>
            <h2 className={sectionTitle}>Customer</h2>
            <p className="mt-5 break-words font-semibold text-palm-900">{booking.name}</p>
            <dl className="mt-5 grid grid-cols-1 gap-4 border-t border-sand-100 pt-5 sm:grid-cols-2">
              <div>
                <dt className={label}>Email</dt>
                <dd>
                  <a href={`mailto:${booking.email}`} className="break-all text-sm font-semibold text-palm-800 hover:underline">
                    {booking.email}
                  </a>
                </dd>
              </div>
              <div>
                <dt className={label}>Kode pesanan</dt>
                <dd className="select-all text-sm font-semibold tracking-widest text-palm-900">{booking.code}</dd>
              </div>
            </dl>
          </div>

          <div className={`${card} overflow-hidden`}>
            <div className="grid grid-cols-1 divide-y divide-sand-200 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
              {[
                ["Check-in", formatStayDate(booking.check_in_date)],
                ["Check-out", formatStayDate(booking.check_out_date)],
                ["Durasi", `${nights} malam`],
              ].map(([name, value]) => (
                <div key={name} className="p-6">
                  <p className={label}>{name}</p>
                  <p className="font-display text-xl font-semibold text-palm-900 sm:text-2xl">{value}</p>
                </div>
              ))}
            </div>
            <dl className="grid grid-cols-1 divide-y divide-sand-100 border-t border-sand-100 text-sm sm:grid-cols-2 sm:divide-x sm:divide-y-0">
              <div className="flex justify-between px-6 py-4">
                <dt className="text-palm-900/60">Jumlah tamu</dt>
                <dd className="font-semibold text-palm-900">{booking.number_of_guests} orang</dd>
              </div>
              <div className="flex justify-between px-6 py-4">
                <dt className="text-palm-900/60">Harga per malam</dt>
                <dd className="font-semibold text-palm-900">{rupiah(price)}</dd>
              </div>
            </dl>
          </div>

          {booking.special_requests && (
            <div className={`${card} p-6`}>
              <h2 className={sectionTitle}>Permintaan khusus</h2>
              <p className="mt-4 whitespace-pre-line rounded-xl bg-sand-100 p-4 text-sm leading-relaxed text-palm-900">{booking.special_requests}</p>
            </div>
          )}
        </div>

        <aside className="space-y-6">
          <div className={`${card} p-6`}>
            <h2 className={sectionTitle}>Ringkasan harga</h2>
            <div className="mt-5 space-y-3 text-sm">
              <div className="flex justify-between gap-3 text-palm-900/70">
                <span>
                  {rupiah(price)} &times; {nights} malam
                </span>
                <span className="font-semibold text-palm-900">{rupiah(price * nights)}</span>
              </div>
              <div className="flex justify-between border-t border-sand-200 pt-3 text-base font-bold text-palm-900">
                <span>Total</span>
                <span>{rupiah(Number(booking.total_price))}</span>
              </div>
            </div>
          </div>

          <div className={`${card} p-6`}>
            <h2 className={sectionTitle}>Ubah status</h2>
            <StatusForm key={`${booking.id}-${booking.status}`} current={booking.status} action={updateBookingStatus.bind(null, booking.id)} />
          </div>

          <div className="rounded-2xl bg-sand-100 p-6 text-sm">
            <p className="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Dibuat</p>
            <p className="mt-1 font-semibold text-palm-900">{formatDateTime(booking.created_at)} WITA</p>
            <p className="mt-4 text-xs font-semibold uppercase tracking-wider text-palm-900/55">Diperbarui</p>
            <p className="mt-1 font-semibold text-palm-900">{formatDateTime(booking.updated_at)} WITA</p>
          </div>
        </aside>
      </div>
    </>
  );
}
