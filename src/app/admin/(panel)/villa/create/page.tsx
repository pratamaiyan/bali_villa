import type { Metadata } from "next";
import { Suspense } from "react";
import { saveVilla } from "@/app/actions/admin";
import { BackLink, Loading, PageHeader } from "@/components/admin/parts";
import { VillaForm } from "@/components/admin/villa-form";
import { requireAdmin } from "@/lib/admin/auth";

export const metadata: Metadata = { title: "Tambah Villa" };

export default function CreateVillaPage() {
  return (
    <Suspense fallback={<Loading />}>
      <CreateVilla />
    </Suspense>
  );
}

async function CreateVilla() {
  await requireAdmin();
  return (
    <>
      <BackLink href="/admin/villas">Kembali ke villa</BackLink>
      <PageHeader kicker="Villa baru" title="Tambah villa" description="Lengkapi informasi villa yang akan ditawarkan." />
      <VillaForm action={saveVilla.bind(null, null)} initial={{}} />
    </>
  );
}
