"use client";

import { useRef, useState, useSyncExternalStore } from "react";
import { useFormStatus } from "react-dom";
import { Spinner } from "@/components/form-bits";
import { animate } from "@/components/motion";

const noSubscribe = () => () => {};

/** Tombol salin kode pesanan; tidak tampil di browser tanpa akses clipboard */
export function CopyCode({ code }: { code: string }) {
  const canCopy = useSyncExternalStore(noSubscribe, () => Boolean(navigator.clipboard), () => false);
  const [copied, setCopied] = useState(false);
  const button = useRef<HTMLButtonElement>(null);
  if (!canCopy) return null;

  return (
    <button
      ref={button}
      type="button"
      onClick={() =>
        navigator.clipboard.writeText(code).then(() => {
          setCopied(true);
          animate(button.current, "pop");
          window.setTimeout(() => setCopied(false), 2000);
        })
      }
      className="inline-flex shrink-0 items-center justify-center rounded-full border border-palm-900/20 bg-white/70 px-6 py-3 text-sm font-semibold text-palm-950 transition hover:border-palm-900 hover:bg-white"
    >
      <span aria-live="polite">{copied ? "Tersalin" : "Salin kode"}</span>
    </button>
  );
}

function ConfirmCancel() {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 disabled:opacity-60">
      {pending && <Spinner />}
      {pending ? "Membatalkan..." : "Ya, batalkan"}
    </button>
  );
}

/** Batalkan pesanan dengan konfirmasi dua langkah (pengganti dialog confirm() di Laravel) */
export function CancelBooking({ action }: { action: () => Promise<void> }) {
  const [confirming, setConfirming] = useState(false);

  if (!confirming) {
    return (
      <button
        type="button"
        onClick={() => setConfirming(true)}
        className="inline-flex w-full items-center justify-center rounded-full border border-red-200 bg-white px-6 py-3 text-sm font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50"
      >
        Batalkan pesanan
      </button>
    );
  }

  return (
    <div className="rounded-2xl border border-red-200 bg-red-50 p-4" role="group" aria-label="Konfirmasi pembatalan">
      <p className="text-sm font-semibold text-red-800">Yakin ingin membatalkan pesanan ini?</p>
      <p className="mt-1 text-xs leading-relaxed text-red-800/75">Pesanan yang sudah dibatalkan tidak bisa diaktifkan lagi.</p>
      <div className="mt-4 flex gap-2">
        <form action={action} className="flex flex-1">
          <ConfirmCancel />
        </form>
        <button
          type="button"
          onClick={() => setConfirming(false)}
          className="inline-flex flex-1 items-center justify-center rounded-full border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-palm-950 transition hover:border-red-300"
        >
          Tidak
        </button>
      </div>
    </div>
  );
}
