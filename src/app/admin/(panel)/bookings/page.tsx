import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { EmptyState, Loading, PageHeader, Pagination, Stat } from "@/components/admin/parts";
import { StatusBadge } from "@/components/status-badge";
import { requireAdmin } from "@/lib/admin/auth";
import { getBookingStats, listBookings, pageNumber } from "@/lib/admin/data";
import { card, tableHead } from "@/lib/admin/ui";
import { formatStayDate, rupiah } from "@/lib/format";

export const metadata: Metadata = { title: "Kelola Booking" };

export default function BookingsPage({ searchParams }: PageProps<"/admin/bookings">) {
  return (
    <Suspense fallback={<Loading />}>
      {searchParams.then((query) => (
        <Bookings page={pageNumber(query.page)} />
      ))}
    </Suspense>
  );
}

async function Bookings({ page }: { page: number }) {
  await requireAdmin();
  const [stats, { rows, total }] = await Promise.all([getBookingStats(), listBookings(page)]);

  return (
    <>
      <PageHeader kicker="Manajemen" title="Kelola booking" description="Semua pemesanan villa dari customer." />

      <div className="mt-8 grid grid-cols-2 gap-4 md:grid-cols-5">
        <Stat label="Total" value={stats.total} />
        <Stat label="Menunggu" value={stats.pending} color="text-amber-600" />
        <Stat label="Dikonfirmasi" value={stats.confirmed} color="text-sky-600" />
        <Stat label="Selesai" value={stats.completed} color="text-palm-600" />
        <Stat label="Dibatalkan" value={stats.cancelled} color="text-red-600" />
      </div>

      <div className={`${card} mt-8 overflow-hidden`}>
        {rows.length ? (
          <div className="overflow-x-auto">
            <table className="table-stack w-full min-w-224 text-sm">
              <thead>
                <tr className={`border-b border-sand-100 ${tableHead}`}>
                  <th className="px-6 py-3.5">ID</th>
                  <th className="px-6 py-3.5">Customer</th>
                  <th className="px-6 py-3.5">Villa</th>
                  <th className="px-6 py-3.5">Menginap</th>
                  <th className="px-6 py-3.5">Total</th>
                  <th className="px-6 py-3.5">Status</th>
                  <th className="px-6 py-3.5">
                    <span className="sr-only">Aksi</span>
                  </th>
                </tr>
              </thead>
              <tbody className="divide-y divide-sand-100">
                {rows.map((booking) => (
                  <tr key={booking.id} className="transition hover:bg-sand-50">
                    <td data-head="" className="px-6 py-4 font-semibold text-palm-900">
                      #{String(booking.id).padStart(4, "0")}
                      <p className="mt-0.5 whitespace-nowrap text-xs font-medium text-palm-900/55">{booking.code}</p>
                    </td>
                    <td data-label="Customer" className="px-6 py-4">
                      <div>
                        <p className="font-semibold text-palm-900">{booking.name}</p>
                        <p className="mt-0.5 break-all text-xs text-palm-900/55">{booking.email}</p>
                      </div>
                    </td>
                    <td data-label="Villa" className="px-6 py-4">
                      <div>
                        <p className="text-palm-900">{booking.villa_name}</p>
                        <p className="mt-0.5 text-xs text-palm-900/55">{booking.villa_location}</p>
                      </div>
                    </td>
                    <td data-label="Menginap" className="whitespace-nowrap px-6 py-4 text-palm-900/75">
                      <div>
                        {formatStayDate(booking.check_in_date)} &rarr; {formatStayDate(booking.check_out_date)}
                        <p className="mt-0.5 text-xs text-palm-900/55">{booking.number_of_nights} malam</p>
                      </div>
                    </td>
                    <td data-label="Total" className="whitespace-nowrap px-6 py-4 font-semibold text-palm-900">{rupiah(Number(booking.total_price))}</td>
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
          <EmptyState title="Belum ada booking">Tidak ada pemesanan untuk ditampilkan.</EmptyState>
        )}
        <Pagination page={page} total={total} href={(target) => `/admin/bookings?page=${target}`} />
      </div>
    </>
  );
}
