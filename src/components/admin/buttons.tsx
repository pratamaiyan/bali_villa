"use client";

import { useId, useRef, type ReactNode } from "react";
import { useFormStatus } from "react-dom";
import { Spinner } from "@/components/form-bits";
import { btnDanger, btnGhost, btnSolid } from "@/lib/admin/ui";

/** Tombol kirim yang nonaktif dan berputar selama form diproses */
export function SubmitButton({ children, pendingText = "Memproses...", className }: { children: ReactNode; pendingText?: string; className: string }) {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className={className}>
      {pending && <Spinner />}
      {pending ? pendingText : children}
    </button>
  );
}

/**
 * Tombol dengan dialog konfirmasi sebelum menjalankan Server Action (pengganti <x-confirm-action>).
 * Memakai <dialog> bawaan browser: fokus terkurung di dialog dan Esc menutupnya.
 */
export function ConfirmAction({
  action,
  trigger,
  triggerClass,
  title,
  message,
  confirm,
  tone = "danger",
  disabled = false,
  fields = {},
}: {
  action: (formData: FormData) => void | Promise<void>;
  trigger: string;
  triggerClass: string;
  title: ReactNode;
  message: ReactNode;
  confirm: string;
  tone?: "danger" | "solid";
  disabled?: boolean;
  /** Isian tersembunyi yang ikut dikirim */
  fields?: Record<string, string>;
}) {
  const dialog = useRef<HTMLDialogElement>(null);
  const titleId = useId();

  return (
    <>
      <button type="button" onClick={() => dialog.current?.showModal()} disabled={disabled} className={triggerClass}>
        {trigger}
      </button>
      <dialog
        ref={dialog}
        aria-labelledby={titleId}
        onClick={(event) => event.target === dialog.current && dialog.current?.close()}
        className="m-auto w-[calc(100%-2rem)] max-w-md rounded-3xl bg-white p-0 text-left text-palm-950 shadow-lift backdrop:bg-palm-950/50 backdrop:backdrop-blur-sm"
      >
        <div className="p-7">
          <h3 id={titleId} className="font-display text-2xl font-semibold text-palm-900">
            {title}
          </h3>
          <div className="mt-2 text-sm font-normal leading-relaxed whitespace-normal text-palm-900/70">{message}</div>
          <form
            action={async (formData) => {
              dialog.current?.close();
              await action(formData);
            }}
            className="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"
          >
            {Object.entries(fields).map(([name, value]) => (
              <input key={name} type="hidden" name={name} value={value} />
            ))}
            <button type="button" onClick={() => dialog.current?.close()} className={`${btnGhost} py-2.5!`}>
              Batal
            </button>
            <button type="submit" className={`${tone === "danger" ? btnDanger : btnSolid} py-2.5!`}>
              {confirm}
            </button>
          </form>
        </div>
      </dialog>
    </>
  );
}
