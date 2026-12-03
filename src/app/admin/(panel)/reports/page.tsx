import type { Metadata } from "next";
import { Suspense } from "react";
import { Loading, PageHeader, Stat } from "@/components/admin/parts";
import { requireAdmin } from "@/lib/admin/auth";
import { getBookingStats } from "@/lib/admin/data";
import { card, sectionTitle } from "@/lib/admin/ui";
import { STATUS_LABELS, type BookingStatus } from "@/lib/booking";
import { rupiah } from "@/lib/format";

export const metadata: Metadata = { title: "Laporan" };

const STATUS_COLORS: Record<BookingStatus, [bar: string, text: string]> = {
  pending: ["bg-amber-500", "text-amber-700"],
  confirmed: ["bg-sky-500", "text-sky-700"],
  completed: ["bg-palm-500", "text-palm-700"],
  cancelled: ["bg-red-500", "text-red-700"],
};

const decimal = (value: number, digits: number) => value.toLocaleString("id-ID", { minimumFractionDigits: digits, maximumFractionDigits: digits });

export default function ReportsPage() {
  return (
    <Suspense fallback={<Loading />}>
      <Reports />
    </Suspense>
  );
}

async function Reports() {
  await requireAdmin();
  const stats = await getBookingStats();
  const active = stats.total - stats.cancelled;
  const statuses = Object.keys(STATUS_LABELS) as BookingStatus[];

  const indicators: [label: string, value: string, hint: string, tone: string][] = [
    ["Booking per tamu", decimal(stats.guests ? stats.total / stats.guests : 0, 2), "Rata-rata jumlah booking tiap email tamu", "bg-palm-50"],
    ["Rata-rata nilai booking", rupiah(active ? stats.revenue / active : 0), "Per booking, tidak termasuk yang dibatalkan", "bg-sand-100"],
    ["Tingkat pembatalan", `${decimal(stats.total ? (stats.cancelled / stats.total) * 100 : 0, 1)}%`, `${stats.cancelled} dari ${stats.total} booking`, "bg-red-50"],
  ];

  return (
    <>
      <PageHeader kicker="Analitik" title="Laporan" description="Analisis data dan performa Bali Villa." />

      <div className="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <Stat label="Total pendapatan" value={<span className="text-2xl">{rupiah(stats.revenue)}</span>} />
        <Stat label="Total booking" value={stats.total} />
        <Stat label="Total tamu" value={stats.guests} />
        <Stat label="Booking dibatalkan" value={stats.cancelled} color="text-red-600" />
      </div>

      <div className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div className={`${card} p-6`}>
          <h2 className={sectionTitle}>Distribusi status booking</h2>
          {stats.total ? (
            <div className="mt-6 space-y-5">
              {statuses.map((status) => {
                const percentage = (stats[status] / stats.total) * 100;
                const [bar, text] = STATUS_COLORS[status];
                return (
                  <div key={status}>
                    <div className="mb-2 flex items-baseline justify-between">
                      <span className="text-sm font-semibold text-palm-900">{STATUS_LABELS[status]}</span>
                      <span className={`text-sm font-bold ${text}`}>
                        {stats[status]} <span className="font-medium text-palm-900/50">({decimal(percentage, 1)}%)</span>
                      </span>
                    </div>
                    <div className="h-2.5 w-full overflow-hidden rounded-full bg-sand-100">
                      <div className={`h-full rounded-full ${bar}`} style={{ width: `${percentage}%` }} />
                    </div>
                  </div>
                );
              })}
            </div>
          ) : (
            <p className="mt-6 text-sm text-palm-900/60">Belum ada data booking.</p>
          )}
        </div>

        <div className={`${card} p-6`}>
          <h2 className={sectionTitle}>Indikator performa</h2>
          <div className="mt-6 space-y-4">
            {indicators.map(([label, value, hint, tone]) => (
              <div key={label} className={`rounded-2xl p-5 ${tone}`}>
                <p className="text-sm font-semibold text-palm-800">{label}</p>
                <p className="mt-1 font-display text-3xl font-semibold text-palm-900">{value}</p>
                <p className="mt-1 text-xs text-palm-900/55">{hint}</p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </>
  );
}
