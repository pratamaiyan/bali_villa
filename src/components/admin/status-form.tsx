"use client";

import { useId, useState } from "react";
import { ConfirmAction } from "@/components/admin/buttons";
import { btnSolid, field, label } from "@/lib/admin/ui";
import { STATUS_LABELS, type BookingStatus } from "@/lib/booking";

/** Pilih status lalu konfirmasi. Halaman memberi key={status} agar pilihan diatur ulang setelah tersimpan. */
export function StatusForm({ current, action }: { current: BookingStatus; action: (formData: FormData) => Promise<void> }) {
  const [status, setStatus] = useState(current);
  const id = useId();

  return (
    <div className="mt-5 space-y-4">
      <div>
        <label className={label} htmlFor={id}>
          Status booking
        </label>
        <select id={id} value={status} onChange={(event) => setStatus(event.target.value as BookingStatus)} className={field}>
          {Object.entries(STATUS_LABELS).map(([value, text]) => (
            <option key={value} value={value}>
              {text}
            </option>
          ))}
        </select>
      </div>
      <ConfirmAction
        action={action}
        fields={{ status }}
        disabled={status === current}
        trigger="Simpan status"
        triggerClass={`${btnSolid} w-full`}
        tone="solid"
        title="Ubah status booking?"
        confirm="Ya, ubah status"
        message={
          <>
            <p>
              Status akan berubah dari <strong>{STATUS_LABELS[current]}</strong> menjadi <strong>{STATUS_LABELS[status]}</strong>.
            </p>
            {status === "confirmed" && <p className="mt-3 rounded-xl bg-palm-50 p-3 text-palm-800">Tamu akan menerima email bahwa pesanannya sudah diproses.</p>}
          </>
        }
      />
    </div>
  );
}
