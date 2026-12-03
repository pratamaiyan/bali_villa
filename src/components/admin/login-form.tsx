"use client";

import { useActionState, useId, useRef, useState } from "react";
import { login } from "@/app/actions/admin-auth";
import { FieldError, FormMessage, Spinner, useFocusFirstError } from "@/components/form-bits";
import { fieldClass, fieldLabelClass, pillDark } from "@/lib/ui";

export function LoginForm() {
  const [state, action, pending] = useActionState(login, {});
  const [show, setShow] = useState(false);
  const form = useRef<HTMLFormElement>(null);
  const id = useId();
  useFocusFirstError(form, state);
  const { errors = {}, values = {} } = state;

  return (
    <form ref={form} action={action} noValidate className="space-y-4">
      <FormMessage message={state.message} />
      <div>
        <label className={fieldLabelClass} htmlFor={`${id}-email`}>
          Alamat email
        </label>
        <input
          id={`${id}-email`}
          name="email"
          type="email"
          autoComplete="username"
          required
          defaultValue={values.email}
          aria-invalid={errors.email ? true : undefined}
          aria-describedby={errors.email ? `${id}-email-error` : undefined}
          className={fieldClass}
        />
        <FieldError id={`${id}-email-error`} message={errors.email} />
      </div>
      <div>
        <label className={fieldLabelClass} htmlFor={`${id}-password`}>
          Password
        </label>
        <div className="relative">
          <input
            id={`${id}-password`}
            name="password"
            type={show ? "text" : "password"}
            autoComplete="current-password"
            required
            aria-invalid={errors.password ? true : undefined}
            aria-describedby={errors.password ? `${id}-password-error` : undefined}
            className={`${fieldClass} pr-20`}
          />
          <button type="button" onClick={() => setShow(!show)} className="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1.5 text-xs font-semibold text-palm-900/60 hover:bg-sand-100 hover:text-palm-950">
            {show ? "Sembunyikan" : "Lihat"}
          </button>
        </div>
        <FieldError id={`${id}-password-error`} message={errors.password} />
      </div>
      <label className="flex cursor-pointer items-center gap-2 text-sm text-palm-900/80">
        <input key={values.remember} type="checkbox" name="remember" value="1" defaultChecked={values.remember === "1"} className="h-4 w-4 rounded accent-palm-800" />
        Ingat saya
      </label>
      <button type="submit" disabled={pending} className={`${pillDark} w-full`}>
        {pending && <Spinner />}
        {pending ? "Memproses..." : "Masuk"}
      </button>
    </form>
  );
}
