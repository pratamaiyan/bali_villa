"use client";

import Link from "next/link";
import { useActionState, useId, useRef, useState } from "react";
import { FieldError, Spinner, useFocusFirstError } from "@/components/form-bits";
import { btnGhost, btnSolid, card, field, label, sectionTitle } from "@/lib/admin/ui";
import { POLICY_OPTIONS } from "@/lib/admin/villa-form";
import type { FormState } from "@/lib/form";
import { photoUrl } from "@/lib/photo";

type Props = {
  action: (previous: FormState, formData: FormData) => Promise<FormState>;
  /** Isian awal; villa baru memakai objek kosong */
  initial: Record<string, string>;
  /** Hanya saat mengubah villa */
  stats?: { rating: number; reviewCount: number };
};

export function VillaForm({ action, initial, stats }: Props) {
  const [state, formAction, pending] = useActionState(action, {});
  const form = useRef<HTMLFormElement>(null);
  const id = useId();
  useFocusFirstError(form, state);
  const errors = state.errors ?? {};
  const values = state.values ?? initial;
  const [url, setUrl] = useState(initial.image_url ?? "");
  const [brokenUrl, setBrokenUrl] = useState("");
  const preview = /^https?:\/\//i.test(url) && url !== brokenUrl;
  const policy = values.cancellation_policy ?? "";
  // Isian "aktif": villa baru dicentang
  const active = state.values ? state.values.is_active === "1" : (initial.is_active ?? "1") === "1";

  const input = (name: string) => ({
    id: `${id}-${name}`,
    name,
    defaultValue: values[name] ?? "",
    "aria-invalid": errors[name] ? true : undefined,
    "aria-describedby": errors[name] ? `${id}-${name}-error` : undefined,
    className: field,
  });
  const title = (name: string, text: string, required = false, hint?: string) => (
    <label className={label} htmlFor={`${id}-${name}`}>
      {text} {required && <span className="text-red-500">*</span>}
      {hint && <span className="font-normal normal-case tracking-normal text-palm-900/45"> ({hint})</span>}
    </label>
  );
  const error = (name: string) => <FieldError id={`${id}-${name}-error`} message={errors[name]} />;

  return (
    <form ref={form} action={formAction} noValidate className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
      {Object.keys(errors).length > 0 && (
        <div role="alert" className="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700 lg:col-span-3">
          Periksa kembali isian yang ditandai.
        </div>
      )}

      <div className="space-y-6 lg:col-span-2">
        <div className={`${card} p-6 sm:p-8`}>
          <h2 className={sectionTitle}>Informasi dasar</h2>
          <div className="mt-6 space-y-5">
            <div>
              {title("name", "Nama villa", true)}
              <input type="text" placeholder="Contoh: Villa Tropical Paradise" {...input("name")} />
              {error("name")}
            </div>
            <div>
              {title("location", "Lokasi", true)}
              <input type="text" placeholder="Contoh: Ubud, Bali" {...input("location")} />
              {error("location")}
            </div>
            <div>
              {title("description", "Deskripsi", true)}
              <textarea rows={5} placeholder="Deskripsikan villa dengan detail dan menarik..." {...input("description")} />
              {error("description")}
            </div>
          </div>
        </div>

        <div className={`${card} p-6 sm:p-8`}>
          <h2 className={sectionTitle}>Harga &amp; kapasitas</h2>
          <div className="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div className="sm:col-span-2">
              {title("price_per_night", "Harga per malam (Rp)", true)}
              <input type="number" min="0" step="any" placeholder="500000" {...input("price_per_night")} />
              {error("price_per_night")}
            </div>
            <div>
              {title("bedrooms", "Kamar tidur", true)}
              <input type="number" min="1" placeholder="3" {...input("bedrooms")} />
              {error("bedrooms")}
            </div>
            <div>
              {title("bathrooms", "Kamar mandi", true)}
              <input type="number" min="1" placeholder="2" {...input("bathrooms")} />
              {error("bathrooms")}
            </div>
            <div className="sm:col-span-2">
              {title("capacity", "Kapasitas tamu", true)}
              <input type="number" min="1" placeholder="8" {...input("capacity")} />
              {error("capacity")}
            </div>
          </div>
        </div>

        <div className={`${card} p-6 sm:p-8`}>
          <h2 className={sectionTitle}>Detail tambahan</h2>
          <div className="mt-6 space-y-5">
            <div>
              {title("amenities", "Fasilitas", false, "pisahkan dengan koma")}
              <textarea rows={3} placeholder="WiFi, AC, Kolam renang, Dapur" {...input("amenities")} />
              {error("amenities")}
            </div>
            <div>
              {title("rules", "Peraturan villa", false, "satu per baris")}
              <textarea rows={4} placeholder={"Check-in 14:00\nCheck-out 11:00\nDilarang merokok"} {...input("rules")} />
              {error("rules")}
            </div>
            <div>
              {title("cancellation_policy", "Kebijakan pembatalan")}
              {/* key: React mengosongkan form setelah action, dan <select> perlu dipasang ulang */}
              <select key={policy} {...input("cancellation_policy")}>
                <option value="">Pilih kebijakan pembatalan</option>
                {Object.entries(POLICY_OPTIONS).map(([value, text]) => (
                  <option key={value} value={value}>
                    {text}
                  </option>
                ))}
                {policy && !(policy in POLICY_OPTIONS) && <option value={policy}>{policy.slice(0, 80)}</option>}
              </select>
              {error("cancellation_policy")}
            </div>
          </div>
        </div>
      </div>

      <div className="space-y-6">
        <div className={`${card} p-6`}>
          <h2 className={sectionTitle}>Foto villa</h2>
          <div className="mt-4 aspect-4/3 overflow-hidden rounded-2xl bg-sand-100">
            {preview ? (
              <img src={photoUrl(url, 800) ?? url} alt="Pratinjau foto villa" onError={() => setBrokenUrl(url)} className="h-full w-full object-cover" />
            ) : (
              <div className="flex h-full w-full items-center justify-center text-xs text-palm-900/40">{url && url === brokenUrl ? "Gambar tidak dapat dimuat" : "Belum ada foto"}</div>
            )}
          </div>
          <div className="mt-4">
            {title("image_url", "URL gambar")}
            <input type="url" placeholder="https://example.com/foto.jpg" onChange={(event) => setUrl(event.target.value.trim())} {...input("image_url")} />
            {error("image_url")}
          </div>
        </div>

        <div className={`${card} p-6`}>
          <h2 className={sectionTitle}>Status</h2>
          {stats && (
            <>
              <div className="mt-4 grid grid-cols-2 gap-3">
                <div className="rounded-xl bg-sand-100 p-4">
                  <p className="text-[11px] font-semibold uppercase tracking-wider text-palm-900/55">Rating</p>
                  <p className="mt-1 font-display text-2xl font-semibold text-palm-900">
                    {stats.rating.toFixed(1)}
                    <span className="text-sm text-palm-900/50"> / 5</span>
                  </p>
                </div>
                <div className="rounded-xl bg-sand-100 p-4">
                  <p className="text-[11px] font-semibold uppercase tracking-wider text-palm-900/55">Ulasan</p>
                  <p className="mt-1 font-display text-2xl font-semibold text-palm-900">{stats.reviewCount}</p>
                </div>
              </div>
              <p className="mt-3 text-xs text-palm-900/50">Rating dan jumlah ulasan dihitung otomatis dari ulasan tamu.</p>
            </>
          )}
          <label className="mt-5 flex cursor-pointer items-start gap-3 rounded-xl border border-sand-200 p-4 transition hover:border-palm-300">
            <input key={String(active)} type="checkbox" name="is_active" value="1" defaultChecked={active} className="mt-0.5 h-5 w-5 accent-palm-800" />
            <span>
              <span className="block text-sm font-semibold text-palm-900">Villa aktif</span>
              <span className="mt-0.5 block text-xs text-palm-900/55">Villa aktif tampil di halaman customer dan bisa dipesan.</span>
            </span>
          </label>
        </div>

        <div className="flex flex-col gap-3">
          <button type="submit" disabled={pending} className={`${btnSolid} w-full py-3.5!`}>
            {pending && <Spinner />}
            {pending ? "Memproses..." : stats ? "Simpan perubahan" : "Tambah villa"}
          </button>
          <Link href="/admin/villas" className={`${btnGhost} w-full`}>
            Batal
          </Link>
        </div>
      </div>
    </form>
  );
}
