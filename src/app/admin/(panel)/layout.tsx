import { Suspense } from "react";
import { logout } from "@/app/actions/admin-auth";
import { SubmitButton } from "@/components/admin/buttons";
import { AdminSidebar } from "@/components/admin/sidebar";
import { Flash } from "@/components/flash";
import { Icon } from "@/components/icon";
import { getAdmin } from "@/lib/admin/auth";
import { countMessages } from "@/lib/admin/data";

// Kerangka panel admin. Bagian yang bergantung pada sesi ada di dalam Suspense; hak akses diperiksa
// requireAdmin() di setiap halaman, bukan di sini (layout tidak dirender ulang saat pindah halaman).

async function UnreadBadge() {
  if (!(await getAdmin())) return null;
  const { unread } = await countMessages();
  if (!unread) return null;
  return <span className="ml-auto rounded-full bg-clay-500 px-2 py-0.5 text-[11px] font-bold text-white">{unread > 99 ? "99+" : unread}</span>;
}

async function Account() {
  const admin = await getAdmin();
  if (!admin) return null;
  return (
    <div className="mt-2 flex items-center gap-3 rounded-xl bg-white/5 p-3">
      <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-clay-500 text-sm font-bold text-white">{admin.name.slice(0, 1).toUpperCase()}</span>
      <div className="min-w-0 flex-1">
        <p className="truncate text-sm font-semibold text-white">{admin.name}</p>
        <p className="truncate text-xs text-sand-200/50">{admin.email}</p>
      </div>
      <form action={logout} className="flex">
        <SubmitButton pendingText="" className="-m-2.5 flex items-center gap-1 p-2.5 text-sand-200/60 transition hover:text-white disabled:opacity-60">
          <Icon name="logout" light className="h-5 w-5" />
          <span className="sr-only">Keluar</span>
        </SubmitButton>
      </form>
    </div>
  );
}

export default function PanelLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <AdminSidebar
        badge={
          <Suspense fallback={null}>
            <UnreadBadge />
          </Suspense>
        }
        account={
          <Suspense fallback={null}>
            <Account />
          </Suspense>
        }
      />
      <div className="lg:pl-64">
        <main className="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:py-10">{children}</main>
      </div>
      <Suspense fallback={null}>
        <Flash />
      </Suspense>
    </>
  );
}
