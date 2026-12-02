// Data kontak bersama halaman Kontak, beranda, dan Server Action form kontak

/** Subjek pesan: [kunci di database, label]; sama dengan ContactMessage::SUBJECTS di Laravel */
export const CONTACT_SUBJECTS: [string, string][] = [
  ["booking", "Pertanyaan pemesanan"],
  ["partnership", "Kerja sama"],
  ["complaint", "Keluhan"],
  ["feedback", "Feedback & saran"],
  ["other", "Lainnya"],
];

export const WA_LINK = `https://wa.me/6281234567890?text=${encodeURIComponent("Halo Bali Villa, saya ingin bertanya tentang villa.")}`;
