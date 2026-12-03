"use server";

import { z } from "zod";
import { CONTACT_SUBJECTS } from "@/lib/contact";
import { fieldErrors, formValues, type FormState } from "@/lib/form";
import { TOO_MANY, withinRateLimit } from "@/lib/rate-limit";
import { createAdminClient } from "@/lib/supabase/admin";

// Port dari ContactController di Laravel; pesannya dibaca admin di menu Pesan (/admin/messages)

export type ContactState = FormState & { sent?: { name: string; email: string } };

const schema = z.object({
  name: z.string().trim().min(1, "Nama lengkap wajib diisi.").max(100, "Nama maksimal 100 karakter."),
  email: z.string().trim().min(1, "Email wajib diisi.").max(150, "Email maksimal 150 karakter.").pipe(z.email("Format email tidak valid.")),
  phone: z.string().trim().max(30, "Nomor telepon maksimal 30 karakter."),
  subject: z
    .string()
    .min(1, "Silakan pilih subjek.")
    .refine((value) => CONTACT_SUBJECTS.some(([key]) => key === value), "Subjek tidak valid."),
  message: z.string().trim().min(1, "Pesan wajib diisi.").min(10, "Pesan minimal 10 karakter.").max(3000, "Pesan maksimal 3000 karakter."),
});

export async function sendContactMessage(_previous: ContactState, formData: FormData): Promise<ContactState> {
  const values = formValues(formData, ["name", "email", "phone", "subject", "message"]);
  if (!(await withinRateLimit("contact", 5, 60))) return { values, message: TOO_MANY };

  const parsed = schema.safeParse(values);
  if (!parsed.success) return { values, errors: fieldErrors(parsed.error) };
  const data = parsed.data;

  const { error } = await createAdminClient()
    .from("contact_messages")
    .insert({ name: data.name, email: data.email, phone: data.phone || null, subject: data.subject, message: data.message });
  if (error) throw new Error(`Gagal menyimpan pesan: ${error.message}`);

  // Form diganti konfirmasi lengkap dengan alamat balasannya
  return { sent: { name: data.name, email: data.email } };
}
