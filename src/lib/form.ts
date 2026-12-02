import type { ZodError } from "zod";

/**
 * Hasil Server Action form (dipakai bersama useActionState): pesan per kolom, isian yang dikirim
 * (agar tidak hilang saat validasi gagal), dan pesan umum di atas form.
 */
export type FormState = {
  errors?: Record<string, string>;
  values?: Record<string, string>;
  message?: string;
};

/** Isian form sebagai teks; kolom yang tidak ada menjadi "" agar pesan "harus diisi" yang muncul */
export function formValues(formData: FormData, keys: string[]): Record<string, string> {
  return Object.fromEntries(keys.map((key) => [key, String(formData.get(key) ?? "")]));
}

/** Pesan pertama untuk setiap kolom */
export function fieldErrors(error: ZodError): Record<string, string> {
  const errors: Record<string, string> = {};
  for (const issue of error.issues) {
    const key = String(issue.path[0] ?? "");
    errors[key] ??= issue.message;
  }
  return errors;
}
