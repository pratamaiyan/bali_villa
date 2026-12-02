"use client";

import Link from "next/link";
import { useActionState, useId, useRef, useState } from "react";
import { FieldError, FormMessage, Spinner, useFocusFirstError } from "@/components/form-bits";
import { animate } from "@/components/motion";
import type { FormState } from "@/lib/form";
import { fieldClass, fieldLabelClass } from "@/lib/ui";

const star =
  "M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z";

/**
 * Form ulasan (baru atau edit). Rating dipilih lewat lima bintang; saat dipilih, bintang sampai pilihan itu
 * meloncat bergiliran. Bintang menyala lewat atribut data-on, tanpa render ulang di setiap gerakan mouse.
 */
export function ReviewForm({
  action,
  bookingUrl,
  initial,
  isEdit,
}: {
  action: (state: FormState, formData: FormData) => Promise<FormState>;
  bookingUrl: string;
  initial: { rating: number; comment: string };
  isEdit: boolean;
}) {
  const [state, formAction, pending] = useActionState(action, {});
  const values = state.values ?? {};
  const errors = state.errors ?? {};
  const [rating, setRating] = useState(Number(values.rating ?? initial.rating) || 0);
  const stars = useRef<HTMLDivElement>(null);
  const form = useRef<HTMLFormElement>(null);
  useFocusFirstError(form, state);
  const uid = useId();

  // Sorotan saat mouse di atas bintang: diatur langsung lewat atribut, lalu kembali ke rating terpilih
  const highlight = (upTo: number) => {
    stars.current?.querySelectorAll<SVGElement>("[data-star]").forEach((icon, index) => icon.toggleAttribute("data-on", index < upTo));
  };

  return (
    <form ref={form} action={formAction} className="mt-8 space-y-8 rounded-[24px] border border-sand-200 bg-white p-6 shadow-soft sm:p-8" data-reveal="">
      <FormMessage message={state.message} />
      <div>
        <p className={fieldLabelClass} id={`${uid}-rating`}>
          Rating
        </p>
        <div ref={stars} className="mt-2 flex items-center gap-1" role="radiogroup" aria-labelledby={`${uid}-rating`} onMouseLeave={() => highlight(rating)}>
          {[1, 2, 3, 4, 5].map((value) => (
            <label key={value} className="cursor-pointer p-0.5" onMouseEnter={() => highlight(value)}>
              <input
                type="radio"
                name="rating"
                value={value}
                defaultChecked={rating === value}
                onChange={() => {
                  setRating(value);
                  highlight(value);
                  stars.current?.querySelectorAll("[data-star]").forEach((icon, index) => index < value && animate(icon, "star", index * 50));
                }}
                className="peer sr-only"
                aria-label={`${value} dari 5`}
                {...(value === 1 && errors.rating ? { "aria-invalid": true, "aria-describedby": `${uid}-rating-error` } : {})}
              />
              <svg
                className="h-10 w-10 text-sand-300 transition duration-150 hover:scale-110 peer-focus-visible:rounded-md peer-focus-visible:ring-2 peer-focus-visible:ring-palm-500 data-on:text-clay-500"
                data-star=""
                {...(value <= rating ? { "data-on": "" } : {})}
                fill="currentColor"
                viewBox="0 0 20 20"
                aria-hidden="true"
              >
                <path d={star} />
              </svg>
            </label>
          ))}
          {rating > 0 && <span className="ml-3 text-sm font-semibold text-palm-900">{rating} / 5</span>}
        </div>
        <FieldError id={`${uid}-rating-error`} message={errors.rating} />
      </div>

      <div>
        <label className={fieldLabelClass} htmlFor={`${uid}-comment`}>
          Komentar <span className="font-normal text-palm-900/45">(opsional)</span>
        </label>
        <textarea
          id={`${uid}-comment`}
          name="comment"
          rows={5}
          maxLength={500}
          defaultValue={values.comment ?? initial.comment}
          className={fieldClass}
          placeholder="Ceritakan pengalaman Anda menginap di villa ini..."
          {...(errors.comment ? { "aria-invalid": true, "aria-describedby": `${uid}-comment-error` } : {})}
        />
        <FieldError id={`${uid}-comment-error`} message={errors.comment} />
      </div>

      <div className="flex flex-col gap-3 sm:flex-row">
        <button type="submit" disabled={pending} className="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-palm-950 px-6 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black disabled:opacity-60">
          {pending && <Spinner />}
          {isEdit ? "Simpan perubahan" : "Kirim ulasan"}
        </button>
        <Link href={bookingUrl} className="inline-flex flex-1 items-center justify-center rounded-full border border-palm-900/20 bg-white px-6 py-3.5 text-sm font-semibold text-palm-950 transition hover:border-palm-900">
          Batal
        </Link>
      </div>
    </form>
  );
}
