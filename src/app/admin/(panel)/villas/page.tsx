import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { deleteVilla } from "@/app/actions/admin";
import { ConfirmAction } from "@/components/admin/buttons";
import { EmptyState, Loading, PageHeader, Pagination, Stat } from "@/components/admin/parts";
import { requireAdmin } from "@/lib/admin/auth";
import { countVillas, listVillas, pageNumber } from "@/lib/admin/data";
import { btnSolid, card, tableHead } from "@/lib/admin/ui";
import { rupiah } from "@/lib/format";
import { photoUrl } from "@/lib/photo";

export const metadata: Metadata = { title: "Kelola Villa" };

export default function VillasAdminPage({ searchParams }: PageProps<"/admin/villas">) {
  return (
    <Suspense fallback={<Loading />}>
      {searchParams.then((query) => (
        <Villas page={pageNumber(query.page)} />
      ))}
    </Suspense>
  );
}

async function Villas({ page }: { page: number }) {
  await requireAdmin();
  const [counts, { rows, total }] = await Promise.all([countVillas(), listVillas(page)]);

  return (
    <>
      <PageHeader
        kicker="Manajemen"
        title="Kelola villa"
        description="Tambah, edit, atau hapus villa dari sistem."
        action={
          <Link href="/admin/villa/create" className={btnSolid}>
            Tambah villa
          </Link>
        }
      />

      <div className="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <Stat label="Total villa" value={counts.total} />
        <Stat label="Aktif" value={counts.active} color="text-palm-600" />
        <Stat label="Nonaktif" value={counts.total - counts.active} color="text-red-600" />
      </div>

      <div className={`${card} mt-8 overflow-hidden`}>
        {rows.length ? (
          <div className="overflow-x-auto">
            <table className="table-stack w-full min-w-208 text-sm">
              <thead>
                <tr className={`border-b border-sand-100 ${tableHead}`}>
                  <th className="px-6 py-3.5">Villa</th>
                  <th className="px-6 py-3.5">Harga / malam</th>
                  <th className="px-6 py-3.5">Rating</th>
                  <th className="px-6 py-3.5">Status</th>
                  <th className="px-6 py-3.5">
                    <span className="sr-only">Aksi</span>
                  </th>
                </tr>
              </thead>
              <tbody className="divide-y divide-sand-100">
                {rows.map((villa) => {
                  const photo = photoUrl(villa.image_url, 160);
                  return (
                    <tr key={villa.id} className="transition hover:bg-sand-50">
                      <td data-head="" className="px-6 py-4">
                        <div className="flex items-center gap-4">
                          <div className="h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-sand-200">
                            {photo && <img src={photo} alt="" loading="lazy" className="h-full w-full object-cover" />}
                          </div>
                          <div className="min-w-0">
                            <p className="truncate font-semibold text-palm-900">{villa.name}</p>
                            <p className="mt-0.5 text-xs text-palm-900/55">{villa.location}</p>
                          </div>
                        </div>
                      </td>
                      <td data-label="Harga / malam" className="whitespace-nowrap px-6 py-4 font-semibold text-palm-900">{rupiah(Number(villa.price_per_night))}</td>
                      <td data-label="Rating" className="whitespace-nowrap px-6 py-4 text-palm-900/75">
                        {villa.review_count ? `${Number(villa.rating).toFixed(1)} (${villa.review_count} ulasan)` : "Belum ada ulasan"}
                      </td>
                      <td data-label="Status" className="px-6 py-4">
                        <span className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset ${villa.is_active ? "bg-palm-50 text-palm-700 ring-palm-200" : "bg-red-50 text-red-700 ring-red-200"}`}>
                          <span className={`h-1.5 w-1.5 rounded-full ${villa.is_active ? "bg-palm-500" : "bg-red-500"}`} />
                          {villa.is_active ? "Aktif" : "Nonaktif"}
                        </span>
                      </td>
                      <td data-actions="" className="px-6 py-4">
                        <div className="flex items-center justify-end gap-4">
                          <Link href={`/admin/villa/${villa.id}/edit`} className="font-semibold text-palm-800 hover:underline">
                            Edit
                          </Link>
                          <ConfirmAction
                            action={deleteVilla.bind(null, villa.id)}
                            trigger="Hapus"
                            triggerClass="font-semibold text-red-600 hover:underline"
                            title="Hapus villa?"
                            message={`Villa ${villa.name} beserta ulasannya akan dihapus permanen. Riwayat pesanannya tetap tersimpan. Tindakan ini tidak dapat dibatalkan.`}
                            confirm="Ya, hapus"
                          />
                        </div>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        ) : (
          <EmptyState title="Belum ada villa">Mulai tambahkan villa pertama ke dalam sistem.</EmptyState>
        )}
        <Pagination page={page} total={total} href={(target) => `/admin/villas?page=${target}`} />
      </div>
    </>
  );
}
