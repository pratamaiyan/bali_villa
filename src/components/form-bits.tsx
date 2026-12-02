"use client";

import { useEffect } from "react";
import type { FormState } from "@/lib/form";

/** Pesan error di bawah kolom */
export function FieldError({ id, message }: { id: string; message?: string }) {
  if (!message) return null;
  return (
    <p id={id} className="mt-1 text-xs text-red-600">
      {message}
    </p>
  );
}

/** Pesan umum di atas form (mis. terlalu banyak percobaan) */
export function FormMessage({ message }: { message?: string }) {
  if (!message) return null;
  return (
    <p role="alert" className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
      {message}
    </p>
  );
}

/** Setelah validasi gagal, fokus (dan gulir) ke kolom bermasalah yang pertama */
export function useFocusFirstError(form: React.RefObject<HTMLFormElement | null>, state: FormState) {
  useEffect(() => {
    if (!state.errors || Object.keys(state.errors).length === 0) return;
    const field = form.current?.querySelector<HTMLElement>('[aria-invalid="true"]');
    field?.focus();
    field?.scrollIntoView({ block: "center", behavior: "smooth" });
  }, [form, state]);
}

/** Spinner kecil di tombol saat form sedang dikirim */
export function Spinner() {
  return (
    <svg className="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
      <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
      <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
    </svg>
  );
}
