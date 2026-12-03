import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { deleteMessage, markMessageRead, markMessageUnread } from "@/app/actions/admin";
import { ConfirmAction, SubmitButton } from "@/components/admin/buttons";
import { MarkRead } from "@/components/admin/mark-read";
import { BackLink, Loading, PageHeader } from "@/components/admin/parts";
import { requireAdmin } from "@/lib/admin/auth";
import { getMessageById } from "@/lib/admin/data";
import { btnGhost, btnSolid, card, sectionTitle } from "@/lib/admin/ui";
import { CONTACT_SUBJECTS } from "@/lib/contact";
import { formatDateTime } from "@/lib/format";

export const metadata: Metadata = { title: "Detail Pesan" };

export default function MessagePage({ params }: PageProps<"/admin/message/[id]">) {
  return (
    <Suspense fallback={<Loading />}>
      {params.then(({ id }) => (
        <Message id={Number(id)} />
      ))}
    </Suspense>
  );
}

function Row({ name, children }: { name: string; children: React.ReactNode }) {
  return (
    <div className="p-5">
      <p className="text-xs font-semibold uppercase tracking-wider text-palm-900/55">{name}</p>
      <div className="mt-1">{children}</div>
    </div>
  );
}

async function Message({ id }: { id: number }) {
  await requireAdmin();
  const message = Number.isSafeInteger(id) && id > 0 ? await getMessageById(id) : null;
  if (!message) notFound();
  const subject = new Map<string, string>(CONTACT_SUBJECTS).get(message.subject) ?? message.subject;

  return (
    <>
      {!message.is_read && <MarkRead key={message.id} action={markMessageRead.bind(null, message.id)} />}
      <BackLink href="/admin/messages">Kembali ke pesan</BackLink>
      <PageHeader kicker={subject} title={`Pesan dari ${message.name}`} description={`Diterima ${formatDateTime(message.created_at)} WITA`} />
      {message.is_read && (
        <p className="mt-3 inline-flex rounded-full bg-palm-50 px-4 py-1.5 text-xs font-semibold text-palm-700 ring-1 ring-inset ring-palm-200">
          Sudah dibaca{message.read_at ? ` · ${formatDateTime(message.read_at)}` : ""}
          {message.reader ? ` oleh ${message.reader.name}` : ""}
        </p>
      )}

      <div className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div className="lg:col-span-2">
          <div className={`${card} p-6 sm:p-8`}>
            <h2 className={sectionTitle}>Isi pesan</h2>
            <p className="mt-5 whitespace-pre-line break-words text-sm leading-7 text-palm-900/80">{message.message}</p>
          </div>
        </div>

        <aside className="space-y-4">
          <div className={`${card} divide-y divide-sand-100 text-sm`}>
            <Row name="Nama">
              <p className="font-semibold text-palm-900">{message.name}</p>
            </Row>
            <Row name="Email">
              <a href={`mailto:${message.email}`} className="break-all font-semibold text-palm-800 hover:underline">
                {message.email}
              </a>
            </Row>
            <Row name="Telepon">
              {message.phone ? (
                <a href={`tel:${message.phone}`} className="font-semibold text-palm-800 hover:underline">
                  {message.phone}
                </a>
              ) : (
                <p className="text-palm-900/50">-</p>
              )}
            </Row>
          </div>

          <a href={`mailto:${message.email}?subject=${encodeURIComponent(`Re: ${subject} - Bali Villa`)}`} className={`${btnSolid} w-full`}>
            Balas via email
          </a>
          <form action={markMessageUnread.bind(null, message.id)}>
            <SubmitButton className={`${btnGhost} w-full`}>Tandai belum dibaca</SubmitButton>
          </form>
          <div className="text-center">
            <ConfirmAction
              action={deleteMessage.bind(null, message.id)}
              trigger="Hapus pesan"
              triggerClass="py-2 text-sm font-semibold text-red-600 hover:underline"
              title="Hapus pesan?"
              message={`Pesan dari ${message.name} akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.`}
              confirm="Ya, hapus"
            />
          </div>
        </aside>
      </div>
    </>
  );
}
