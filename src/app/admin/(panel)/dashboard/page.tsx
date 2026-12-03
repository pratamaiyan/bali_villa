import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { Loading, PageHeader } from "@/components/admin/parts";
import { Icon } from "@/components/icon";
import { StatusBadge } from "@/components/status-badge";
import { requireAdmin } from "@/lib/admin/auth";
import { countVillas, getBookingStats, listBookings } from "@/lib/admin/data";
import { btnSolid, card, sectionTitle, tableHead } from "@/lib/admin/ui";
import { formatStayDate, rupiah } from "@/lib/format";

export const metadata: Metadata = { title: "Dashboard" };

export default function DashboardPage() {
  return (
    <Suspense fallback={<Loading />}>
      <Dashboard />
    </Suspense>
  );
}

async function Dashboard() {
  await requireAdmin();
  const [stats, villas, recent] = await Promise.all([getBookingStats(), countVillas(), listBookings(1)]);

  const cards: [label: string, value: string | number, hint: string, iconClass: string, icon: string][] = [
    ["Total pendapatan", rupiah(stats.revenue), "Tidak termasuk booking dibatalkan", "bg-palm-100", "wallet"],
    ["Total booking", stats.total, `${stats.confirmed} sudah dikonfirmasi`, "bg-sand-200", "calendar-outline"],
    ["Menunggu konfirmasi", stats.pending, "Perlu ditinjau", "bg-clay-100", "file"],
    ["Total tamu", stats.guests, `${villas.total} villa terdaftar`, "bg-palm-100", "group"],
  ];

  return (
    <>
      <PageHeader
        kicker="Ringkasan"
        title="Dashboard"
        description="Pantau aktivitas Bali Villa dari satu tempat."
        action={
          <Link href="/admin/villa/create" className={btnSolid}>
            Tambah villa
          </Link>
        }
      />

      <div className="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        {cards.map(([label, value, hint, iconClass, icon]) => (
          <div key={label} className={`${card} p-6`}>
            <div className="flex items-center justify-between gap-3">
              <p className="min-w-0 text-sm font-medium text-palm-900/65">{label}</p>
              <span className={`flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl ${iconClass}`}>
                <Icon name={icon} className="h-6 w-6" />
              </span>
            </div>
            <p className="mt-3 font-display text-2xl font-semibold text-palm-900 sm:text-3xl xl:text-2xl 2xl:text-3xl">{value}</p>
            <p className="mt-4 text-xs text-palm-900/50">{hint}</p>
          </div>
        ))}
      </div>

      {stats.pending > 0 && (
        <Link href="/admin/bookings" className="mt-6 flex items-center justify-between gap-4 rounded-2xl border border-clay-200 bg-clay-50 px-6 py-4 transition hover:border-clay-300">
          <p className="text-sm font-semibold text-palm-900">
            {stats.pending} booking menunggu konfirmasi <span className="font-normal text-palm-900/60">&middot; tinjau sekarang</span>
          </p>
          <span className="text-clay-600" aria-hidden="true">
            &rarr;
          </span>
        </Link>
      )}

      <div className={`${card} mt-8 overflow-hidden`}>
        <div className="flex items-center justify-between px-6 py-5">
          <h2 className={sectionTitle}>Booking terbaru</h2>
          <Link href="/admin/bookings" className="inline-block py-2 text-sm font-semibold text-palm-800 hover:underline">
            Lihat semua
          </Link>
        </div>
        {recent.rows.length ? (
          <div className="overflow-x-auto">
            <table className="table-stack w-full min-w-160 text-sm">
              <thead>
                <tr className={`border-y border-sand-100 ${tableHead}`}>
                  <th className="px-6 py-3.5">Villa</th>
                  <th className="px-6 py-3.5">Customer</th>
                  <th className="px-6 py-3.5">Check-in</th>
                  <th className="px-6 py-3.5">Total</th>
                  <th className="px-6 py-3.5">Status</th>
                  <th className="px-6 py-3.5">
                    <span className="sr-only">Aksi</span>
                  </th>
                </tr>
              </thead>
              <tbody className="divide-y divide-sand-100">
                {recent.rows.slice(0, 5).map((booking) => (
                  <tr key={booking.id} className="transition hover:bg-sand-50">
                    <td data-head="" className="px-6 py-4 font-semibold text-palm-900">{booking.villa_name}</td>
                    <td data-label="Customer" className="px-6 py-4 text-palm-900/75">{booking.name}</td>
                    <td data-label="Check-in" className="px-6 py-4 text-palm-900/75">{formatStayDate(booking.check_in_date)}</td>
                    <td data-label="Total" className="px-6 py-4 font-semibold text-palm-900">{rupiah(Number(booking.total_price))}</td>
                    <td data-label="Status" className="px-6 py-4">
                      <StatusBadge status={booking.status} />
                    </td>
                    <td data-actions="" className="px-6 py-4 text-right">
                      <Link href={`/admin/booking/${booking.id}`} className="font-semibold text-palm-800 hover:underline">
                        Detail
                      </Link>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        ) : (
          <div className="border-t border-sand-100 px-6 py-14 text-center">
            <p className="font-display text-lg font-semibold text-palm-900">Belum ada booking</p>
            <p className="mt-1 text-sm text-palm-900/60">Booking baru dari customer akan muncul di sini.</p>
          </div>
        )}
      </div>
    </>
  );
}
