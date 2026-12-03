import type { Metadata } from "next";
import Link from "next/link";
import { Suspense } from "react";
import { deleteMessage, markAllMessagesRead, markMessageRead } from "@/app/actions/admin";
import { ConfirmAction, SubmitButton } from "@/components/admin/buttons";
import { EmptyState, Loading, PageHeader, Pagination, Stat } from "@/components/admin/parts";
import { requireAdmin } from "@/lib/admin/auth";
import { countMessages, listMessages, pageNumber } from "@/lib/admin/data";
import { btnGhost, card } from "@/lib/admin/ui";
import { CONTACT_SUBJECTS } from "@/lib/contact";
import { formatDateTime } from "@/lib/format";

export const metadata: Metadata = { title: "Pesan Masuk" };

export default function MessagesPage({ searchParams }: PageProps<"/admin/messages">) {
  return (
    <Suspense fallback={<Loading />}>
      {searchParams.then((query) => (
        <Messages page={pageNumber(query.page)} unreadOnly={query.filter === "unread"} />
      ))}
    </Suspense>
  );
}

async function Messages({ page, unreadOnly }: { page: number; unreadOnly: boolean }) {
  await requireAdmin();
  const [counts, { rows, total }] = await Promise.all([countMessages(), listMessages(page, unreadOnly)]);
  const subjects = new Map<string, string>(CONTACT_SUBJECTS);
  const tab = (active: boolean) => `rounded-full px-5 py-2 transition ${active ? "bg-palm-800 text-white" : "text-palm-900/70 hover:text-palm-900"}`;

  return (
    <>
      <PageHeader kicker="Manajemen" title="Pesan masuk" description="Pesan yang dikirim pengunjung lewat halaman Kontak." />

      <div className="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <Stat label="Total pesan" value={counts.total} />
        <Stat label="Belum dibaca" value={counts.unread} color="text-clay-600" />
      </div>

      <div className="mt-8 flex flex-wrap items-center justify-between gap-3">
        <div className="inline-flex rounded-full border border-sand-200 bg-white p-1 text-sm font-semibold">
          <Link href="/admin/messages" className={tab(!unreadOnly)} aria-current={!unreadOnly ? "page" : undefined}>
            Semua
          </Link>
          <Link href="/admin/messages?filter=unread" className={tab(unreadOnly)} aria-current={unreadOnly ? "page" : undefined}>
            Belum dibaca
          </Link>
        </div>
        {counts.unread > 0 && (
          <form action={markAllMessagesRead}>
            <SubmitButton className={`${btnGhost} py-2.5!`}>Tandai semua sudah dibaca</SubmitButton>
          </form>
        )}
      </div>

      <div className={`${card} mt-4 overflow-hidden`}>
        {rows.length ? (
          <ul className="divide-y divide-sand-100">
            {rows.map((message) => (
              <li key={message.id} className={`flex items-start gap-4 px-6 py-5 transition hover:bg-sand-50 ${message.is_read ? "" : "bg-clay-50/40"}`}>
                <span className={`mt-2 h-2.5 w-2.5 shrink-0 rounded-full ${message.is_read ? "bg-transparent" : "bg-clay-500"}`} aria-hidden="true" />
                <Link href={`/admin/message/${message.id}`} className="min-w-0 flex-1">
                  <div className="flex flex-wrap items-center gap-x-3 gap-y-1">
                    <p className={`${message.is_read ? "font-medium" : "font-bold"} text-palm-900`}>{message.name}</p>
                    <span className="rounded-full bg-palm-50 px-2.5 py-0.5 text-[11px] font-semibold text-palm-700 ring-1 ring-inset ring-palm-200">
                      {subjects.get(message.subject) ?? message.subject}
                    </span>
                  </div>
                  <p className="mt-0.5 truncate text-xs text-palm-900/55">{message.email}</p>
                  <p className="mt-2 line-clamp-2 text-sm text-palm-900/75">{message.message}</p>
                  <p className={`mt-2 text-xs ${message.is_read ? "text-palm-600" : "font-semibold text-clay-600"}`}>
                    {message.is_read
                      ? `Sudah dibaca${message.read_at ? ` · ${formatDateTime(message.read_at)}` : ""}${message.reader ? ` oleh ${message.reader.name}` : ""}`
                      : "Belum dibaca"}
                  </p>
                </Link>
                <div className="flex shrink-0 flex-col items-end gap-2 text-right">
                  <p className="whitespace-nowrap text-xs text-palm-900/55">{formatDateTime(message.created_at)}</p>
                  {!message.is_read && (
                    <form action={markMessageRead.bind(null, message.id)}>
                      <SubmitButton className="inline-flex items-center gap-1.5 py-1.5 text-xs font-semibold text-palm-800 hover:underline">Tandai dibaca</SubmitButton>
                    </form>
                  )}
                  <ConfirmAction
                    action={deleteMessage.bind(null, message.id)}
                    trigger="Hapus"
                    triggerClass="py-1.5 text-xs font-semibold text-red-600 hover:underline"
                    title="Hapus pesan?"
                    message={`Pesan dari ${message.name} akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.`}
                    confirm="Ya, hapus"
                  />
                </div>
              </li>
            ))}
          </ul>
        ) : (
          <EmptyState title={unreadOnly ? "Tidak ada pesan baru" : "Belum ada pesan"}>Pesan dari halaman Kontak akan muncul di sini.</EmptyState>
        )}
        <Pagination page={page} total={total} href={(target) => `/admin/messages?${unreadOnly ? "filter=unread&" : ""}page=${target}`} />
      </div>
    </>
  );
}
