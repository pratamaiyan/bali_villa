import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { deactivateVilla, saveVilla } from "@/app/actions/admin";
import { ConfirmAction } from "@/components/admin/buttons";
import { BackLink, Loading, PageHeader } from "@/components/admin/parts";
import { VillaForm } from "@/components/admin/villa-form";
import { requireAdmin } from "@/lib/admin/auth";
import { getVillaById } from "@/lib/admin/data";
import { btnDanger } from "@/lib/admin/ui";

export const metadata: Metadata = { title: "Edit Villa" };

export default function EditVillaPage({ params }: PageProps<"/admin/villa/[id]/edit">) {
  return (
    <Suspense fallback={<Loading />}>
      {params.then(({ id }) => (
        <EditVilla id={Number(id)} />
      ))}
    </Suspense>
  );
}

async function EditVilla({ id }: { id: number }) {
  await requireAdmin();
  const villa = Number.isSafeInteger(id) && id > 0 ? await getVillaById(id) : null;
  if (!villa) notFound();

  const initial: Record<string, string> = {
    name: villa.name,
    location: villa.location,
    description: villa.description,
    price_per_night: String(Number(villa.price_per_night)),
    bedrooms: String(villa.bedrooms),
    bathrooms: String(villa.bathrooms),
    capacity: String(villa.capacity),
    amenities: (villa.amenities ?? []).join(", "),
    rules: villa.rules ?? "",
    cancellation_policy: villa.cancellation_policy ?? "",
    image_url: villa.image_url ?? "",
    is_active: villa.is_active ? "1" : "",
  };

  return (
    <>
      <BackLink href="/admin/villas">Kembali ke villa</BackLink>
      <PageHeader kicker="Edit villa" title={villa.name} description="Perbarui informasi villa ini." />
      <VillaForm key={villa.id} action={saveVilla.bind(null, villa.id)} initial={initial} stats={{ rating: Number(villa.rating), reviewCount: villa.review_count }} />

      <div className="mt-6 rounded-2xl border border-red-200 bg-red-50/60 p-6">
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 className="font-display text-lg font-semibold text-red-900">Zona berbahaya</h2>
            <p className="mt-1 text-sm text-red-800/80">
              {villa.is_active
                ? "Nonaktifkan villa untuk menyembunyikannya dari customer. Data tidak akan dihapus."
                : "Villa ini sedang nonaktif. Aktifkan kembali lewat pengaturan status di atas."}
            </p>
          </div>
          {villa.is_active && (
            <ConfirmAction
              action={deactivateVilla.bind(null, villa.id)}
              trigger="Nonaktifkan villa"
              triggerClass={`${btnDanger} py-2.5!`}
              title="Nonaktifkan villa?"
              message="Villa akan disembunyikan dari halaman customer. Data tidak dihapus dan villa dapat diaktifkan kembali kapan saja."
              confirm="Ya, nonaktifkan"
            />
          )}
        </div>
      </div>
    </>
  );
}
