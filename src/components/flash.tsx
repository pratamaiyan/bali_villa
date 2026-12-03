"use client";

import { usePathname, useSearchParams } from "next/navigation";
import { useEffect, useState } from "react";

// Notifikasi singkat setelah sebuah aksi (pengganti flash success/error di Laravel). Server Action mengarahkan
// ke halaman dengan ?info=<kunci>; hanya kunci di daftar ini yang ditampilkan, jadi isi URL tidak bisa
// dipakai untuk menampilkan teks sembarangan. Parameternya dibuang dari URL setelah dibaca.

const MESSAGES: Record<string, ["success" | "error", string]> = {
  dibuat: ["success", "Pemesanan berhasil dibuat! Simpan kode pesanan Anda."],
  dibatalkan: ["success", "Pemesanan berhasil dibatalkan."],
  "tidak-bisa-batal": ["error", "Pemesanan ini tidak dapat dibatalkan."],
  "ulasan-terkirim": ["success", "Ulasan berhasil ditambahkan. Terima kasih atas masukan Anda."],
  "ulasan-diperbarui": ["success", "Ulasan berhasil diperbarui."],
  "belum-selesai": ["error", "Hanya pesanan yang sudah selesai yang bisa diulas."],
  "sudah-diulas": ["error", "Anda sudah memberikan ulasan untuk pesanan ini."],
  "villa-hilang": ["error", "Villa untuk pesanan ini sudah tidak ada, jadi belum bisa diulas."],
  akses: ["error", "Masukkan email dan kode pesanan untuk membuka pesanan ini."],
  // Admin
  masuk: ["success", "Selamat datang kembali."],
  keluar: ["success", "Anda telah logout"],
  "status-diubah": ["success", "Status pemesanan berhasil diperbarui."],
  "email-terkirim": ["success", "Status diperbarui. Email pemberitahuan dikirim ke tamu."],
  "email-belum-diatur": ["error", "Status diperbarui, tetapi email belum terkirim: RESEND_API_KEY belum diisi."],
  "email-gagal": ["error", "Status diperbarui, tetapi email ke tamu gagal dikirim. Periksa pengaturan email."],
  "villa-ditambah": ["success", "Villa berhasil ditambahkan."],
  "villa-diperbarui": ["success", "Villa berhasil diperbarui."],
  "villa-dihapus": ["success", "Villa berhasil dihapus."],
  "villa-nonaktif": ["success", "Villa berhasil dinonaktifkan."],
  "pesan-dibaca": ["success", "Semua pesan ditandai sudah dibaca."],
  "pesan-belum-dibaca": ["success", "Pesan ditandai belum dibaca."],
  "pesan-dihapus": ["success", "Pesan berhasil dihapus."],
};

/** Notifikasi milik halaman ini; pindah halaman memasangnya ulang, jadi notifikasi halaman sebelumnya hilang */
export function Flash() {
  return <PageFlash key={usePathname()} />;
}

function PageFlash() {
  const info = useSearchParams().get("info");
  const [shown, setShown] = useState<string | null>(null);

  // Simpan kunci yang sedang tampil, karena parameternya segera dibuang dari URL
  if (info && MESSAGES[info] && info !== shown) setShown(info);

  useEffect(() => {
    if (!shown) return;
    const url = new URL(window.location.href);
    if (url.searchParams.has("info")) {
      url.searchParams.delete("info");
      history.replaceState(history.state, "", url.pathname + url.search + url.hash);
    }
    const timer = window.setTimeout(() => setShown(null), 5000);
    return () => window.clearTimeout(timer);
  }, [shown]);

  if (!shown) return null;
  const [type, message] = MESSAGES[shown];
  const success = type === "success";

  return (
    <div className="pointer-events-none fixed inset-x-4 top-24 z-[60] flex justify-end sm:inset-x-auto sm:right-6">
      <div
        role={success ? "status" : "alert"}
        className="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border border-sand-200 bg-white p-4 shadow-lift"
        data-intro=""
      >
        <span className={`mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full ${success ? "bg-palm-100 text-palm-800" : "bg-red-50 text-red-600"}`} aria-hidden="true">
          <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" d={success ? "M5 13l4 4L19 7" : "M12 8v4m0 4h.01"} />
          </svg>
        </span>
        <p className="flex-1 pt-0.5 text-sm leading-relaxed text-palm-950">{message}</p>
        <button type="button" onClick={() => setShown(null)} className="-mr-1 -mt-1 flex h-8 w-8 items-center justify-center rounded-full text-palm-900/50 transition hover:bg-sand-100 hover:text-palm-950" aria-label="Tutup">
          <svg className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
            <path strokeLinecap="round" d="M6 6l12 12M18 6L6 18" />
          </svg>
        </button>
      </div>
    </div>
  );
}
