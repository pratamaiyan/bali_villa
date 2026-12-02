"use client";

import { useActionState, useId, useRef } from "react";
import { lookupBooking } from "@/app/actions/bookings";
import { FieldError, FormMessage, Spinner, useFocusFirstError } from "@/components/form-bits";
import type { FormState } from "@/lib/form";
import { fieldClass, fieldLabelClass } from "@/lib/ui";

/** Form Cek Pesanan: email + kode; ?kode= dari tautan mengisi kolom kodenya */
export function LookupForm({ code }: { code: string }) {
  const [state, action, pending] = useActionState<FormState, FormData>(lookupBooking, {});
  const values = state.values ?? {};
  const errors = state.errors ?? {};
  const form = useRef<HTMLFormElement>(null);
  useFocusFirstError(form, state);
  const uid = useId();
  const invalid = (name: string) => (errors[name] ? { "aria-invalid": true, "aria-describedby": `${uid}-${name}-error` } : {});

  return (
    <form ref={form} action={action} className="space-y-6 rounded-[24px] border border-sand-200 bg-white p-6 shadow-soft sm:p-10" data-reveal="">
      <FormMessage message={state.message} />
      <div>
        <label className={fieldLabelClass} htmlFor={`${uid}-email`}>
          Email
        </label>
        <input
          id={`${uid}-email`}
          type="email"
          name="email"
          defaultValue={values.email}
          maxLength={150}
          autoComplete="email"
          placeholder="nama@email.com"
          className={fieldClass}
          required
          {...invalid("email")}
        />
        <FieldError id={`${uid}-email-error`} message={errors.email} />
      </div>

      <div>
        <label className={fieldLabelClass} htmlFor={`${uid}-code`}>
          Kode pesanan
        </label>
        <input
          id={`${uid}-code`}
          type="text"
          name="code"
          defaultValue={values.code ?? code}
          maxLength={20}
          autoComplete="off"
          spellCheck={false}
          placeholder="BV-XXXXXXXX"
          className={`${fieldClass} text-lg! font-semibold uppercase tracking-[0.16em]`}
          required
          {...invalid("code")}
        />
        <FieldError id={`${uid}-code-error`} message={errors.code} />
      </div>

      <button
        type="submit"
        disabled={pending}
        className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-palm-950 py-4 text-sm font-semibold text-sand-50 transition hover:bg-black focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 disabled:opacity-60"
      >
        {pending && <Spinner />}
        {pending ? "Mencari pesanan..." : "Lihat pesanan"}
      </button>
    </form>
  );
}
