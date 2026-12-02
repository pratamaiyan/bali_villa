"use client";

import { useActionState, useEffect, useId, useRef, useState } from "react";
import { sendContactMessage, type ContactState } from "@/app/actions/contact";
import { FieldError, FormMessage, Spinner, useFocusFirstError } from "@/components/form-bits";
import { CONTACT_SUBJECTS, WA_LINK } from "@/lib/contact";
import { fieldClass, fieldLabelClass } from "@/lib/ui";

const required = (
  <span className="text-clay-600" aria-hidden="true">
    *
  </span>
);
const linkClass = "font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800";

/** Konfirmasi pengganti form setelah pesan tersimpan; mendapat fokus agar pembaca layar ikut membacanya */
function Sent({ sent, onAgain, compact = false }: { sent: NonNullable<ContactState["sent"]>; onAgain: () => void; compact?: boolean }) {
  const box = useRef<HTMLDivElement>(null);
  useEffect(() => box.current?.focus(), []);
  return (
    <div ref={box} tabIndex={-1} role="status" className={`rounded-[20px] border border-sand-200 bg-white outline-hidden ${compact ? "p-6" : "p-6 sm:p-10"}`}>
      <span className="flex h-12 w-12 items-center justify-center rounded-full bg-palm-100 text-palm-800" aria-hidden="true">
        <svg className="h-6 w-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
        </svg>
      </span>
      <h3 className="mt-6 text-2xl font-semibold tracking-tight text-palm-950">Pesan Anda sudah kami terima.</h3>
      <p className="mt-3 max-w-lg text-sm leading-relaxed text-palm-900/75">
        Terima kasih, {sent.name}. Balasan kami kirim ke <span className="break-all font-semibold text-palm-950">{sent.email}</span> dalam satu hari kerja. Bila mendesak, hubungi kami lewat{" "}
        <a href={WA_LINK} target="_blank" rel="noopener" className={linkClass}>
          WhatsApp
        </a>
        .
      </p>
      <button type="button" onClick={onAgain} className="mt-8 inline-flex items-center rounded-full border border-palm-900/20 bg-white px-6 py-3 text-sm font-semibold text-palm-950 transition hover:border-palm-900">
        Tulis pesan lain
      </button>
    </div>
  );
}

/** Form kontak halaman Kontak: pilihan topik (kapsul) mengganti contoh isi pesan; ?subjek= memilihkan topiknya */
export function ContactForm({ hints, preset }: { hints: Record<string, string>; preset: string }) {
  // "Tulis pesan lain" memasang form baru (state action ikut kosong lagi)
  const [round, setRound] = useState(0);
  return <ContactFormRound key={round} hints={hints} preset={preset} onAgain={() => setRound((value) => value + 1)} />;
}

function ContactFormRound({ hints, preset, onAgain }: { hints: Record<string, string>; preset: string; onAgain: () => void }) {
  const [state, action, pending] = useActionState<ContactState, FormData>(sendContactMessage, {});
  const values = state.values ?? {};
  const errors = state.errors ?? {};
  const [subject, setSubject] = useState(values.subject ?? preset);
  const form = useRef<HTMLFormElement>(null);
  useFocusFirstError(form, state);
  const invalid = (name: string) => (errors[name] ? { "aria-invalid": true, "aria-describedby": `c-${name}-error` } : {});

  if (state.sent) return <Sent sent={state.sent} onAgain={onAgain} />;

  return (
    <form ref={form} action={action} data-reveal="">
      <FormMessage message={state.message} />
      <fieldset className={state.message ? "mt-5" : ""}>
        <legend className={`${fieldLabelClass} mb-2.5`}>Tentang apa pesan Anda? {required}</legend>
        <div className="flex flex-wrap gap-2">
          {CONTACT_SUBJECTS.map(([key, label], index) => (
            // Radio transparan menutupi pilihannya, jadi klik, fokus keyboard, dan pesan "wajib dipilih" dari browser tetap di tempatnya
            <label key={key} className="relative">
              <input
                type="radio"
                name="subject"
                value={key}
                defaultChecked={(values.subject ?? preset) === key}
                onChange={() => setSubject(key)}
                required
                className="peer absolute inset-0 h-full w-full cursor-pointer appearance-none rounded-full opacity-0"
                {...(index === 0 ? invalid("subject") : {})}
              />
              <span className="inline-flex items-center rounded-full border border-palm-900/15 bg-white px-4 py-2 text-[13px] font-medium text-palm-900/80 transition peer-checked:border-palm-950 peer-checked:bg-palm-950 peer-checked:text-white peer-hover:border-palm-900/40 peer-focus-visible:ring-2 peer-focus-visible:ring-palm-500 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-sand-100">
                {label}
              </span>
            </label>
          ))}
        </div>
        <FieldError id="c-subject-error" message={errors.subject} />
      </fieldset>

      <div className="mt-6">
        <label className={fieldLabelClass} htmlFor="c-message">
          Pesan {required}
        </label>
        <textarea
          id="c-message"
          name="message"
          rows={6}
          minLength={10}
          maxLength={3000}
          required
          defaultValue={values.message}
          className={fieldClass}
          placeholder={hints[subject] ?? hints[""]}
          {...invalid("message")}
        />
        <FieldError id="c-message-error" message={errors.message} />
      </div>

      <div className="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
          <label className={fieldLabelClass} htmlFor="c-name">
            Nama {required}
          </label>
          <input id="c-name" name="name" type="text" maxLength={100} autoComplete="name" required defaultValue={values.name} className={fieldClass} placeholder="Nama lengkap" {...invalid("name")} />
          <FieldError id="c-name-error" message={errors.name} />
        </div>
        <div>
          <label className={fieldLabelClass} htmlFor="c-email">
            Email {required}
          </label>
          <input id="c-email" name="email" type="email" maxLength={150} autoComplete="email" required defaultValue={values.email} className={fieldClass} placeholder="nama@email.com" {...invalid("email")} />
          <FieldError id="c-email-error" message={errors.email} />
        </div>
        <div>
          <label className={fieldLabelClass} htmlFor="c-phone">
            WhatsApp / telepon <span className="font-normal text-palm-900/50">(opsional)</span>
          </label>
          <input id="c-phone" name="phone" type="tel" maxLength={30} autoComplete="tel" defaultValue={values.phone} className={fieldClass} placeholder="+62 812-…" {...invalid("phone")} />
          <FieldError id="c-phone-error" message={errors.phone} />
        </div>
      </div>

      <div className="mt-8 flex flex-col gap-4 border-t border-palm-900/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
        <p className="text-xs leading-relaxed text-palm-900/55 sm:max-w-xs">Data ini hanya kami pakai untuk membalas pesan Anda.</p>
        <button
          type="submit"
          disabled={pending}
          className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-palm-950 px-8 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black disabled:opacity-60 sm:w-auto"
        >
          {pending && <Spinner />}
          {pending ? "Mengirim..." : "Kirim pesan"}
          {!pending && (
            <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24" aria-hidden="true">
              <path strokeLinecap="round" strokeLinejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
            </svg>
          )}
        </button>
      </div>
    </form>
  );
}

/** Form kontak ringkas di beranda (bagian "Hubungi kami"); dikirim ke action yang sama dengan halaman Kontak */
export function HomeContactForm() {
  const [round, setRound] = useState(0);
  return <HomeContactRound key={round} onAgain={() => setRound((value) => value + 1)} />;
}

function HomeContactRound({ onAgain }: { onAgain: () => void }) {
  const [state, action, pending] = useActionState<ContactState, FormData>(sendContactMessage, {});
  const values = state.values ?? {};
  const errors = state.errors ?? {};
  const form = useRef<HTMLFormElement>(null);
  useFocusFirstError(form, state);
  // id unik: beranda bisa tersimpan tersembunyi di DOM saat halaman lain dibuka
  const uid = useId();
  const id = (name: string) => `${uid}-${name}`;
  const invalid = (name: string) => (errors[name] ? { "aria-invalid": true, "aria-describedby": id(`${name}-error`) } : {});

  if (state.sent) {
    return (
      <div className="mt-8">
        <Sent sent={state.sent} onAgain={onAgain} compact />
      </div>
    );
  }

  return (
    <form ref={form} action={action} className="mt-8 space-y-5">
      <FormMessage message={state.message} />
      <div>
        <label htmlFor={id("name")} className={fieldLabelClass}>
          Nama {required}
        </label>
        <input id={id("name")} name="name" type="text" maxLength={100} autoComplete="name" required placeholder="Nama lengkap" defaultValue={values.name} className={fieldClass} {...invalid("name")} />
        <FieldError id={id("name-error")} message={errors.name} />
      </div>
      <div>
        <label htmlFor={id("email")} className={fieldLabelClass}>
          Email {required}
        </label>
        <input id={id("email")} name="email" type="email" maxLength={150} autoComplete="email" required placeholder="nama@email.com" defaultValue={values.email} className={fieldClass} {...invalid("email")} />
        <FieldError id={id("email-error")} message={errors.email} />
      </div>
      <div>
        <label htmlFor={id("subject")} className={fieldLabelClass}>
          Topik {required}
        </label>
        <select id={id("subject")} name="subject" required defaultValue={values.subject ?? ""} key={values.subject ?? ""} className={fieldClass} {...invalid("subject")}>
          <option value="">Pilih topik</option>
          {CONTACT_SUBJECTS.map(([key, label]) => (
            <option key={key} value={key}>
              {label}
            </option>
          ))}
        </select>
        <FieldError id={id("subject-error")} message={errors.subject} />
      </div>
      <div>
        <label htmlFor={id("message")} className={fieldLabelClass}>
          Pesan {required}
        </label>
        <textarea id={id("message")} name="message" rows={5} minLength={10} maxLength={3000} required placeholder="Tulis pertanyaan Anda" defaultValue={values.message} className={fieldClass} {...invalid("message")} />
        <FieldError id={id("message-error")} message={errors.message} />
      </div>
      <button type="submit" disabled={pending} className="inline-flex items-center justify-center gap-2 rounded-full bg-palm-950 px-8 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black disabled:opacity-60">
        {pending && <Spinner />}
        {pending ? "Mengirim..." : "Kirim pesan"}
      </button>
    </form>
  );
}
