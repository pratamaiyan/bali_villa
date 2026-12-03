"use client";

import { useEffect } from "react";

/**
 * Menandai pesan sudah dibaca setelah detailnya benar-benar tampil. Tidak dilakukan saat render di server,
 * supaya pengambilan di latar belakang (prefetch) tidak ikut menandai pesan.
 */
export function MarkRead({ action }: { action: () => Promise<void> }) {
  useEffect(() => {
    void action();
    // Sekali per pembukaan halaman, bukan setiap action dibuat ulang oleh server
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);
  return null;
}
