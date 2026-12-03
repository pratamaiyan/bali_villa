import "server-only";
import { formatStayDate, rupiah } from "@/lib/format";
import type { BookingRow } from "@/lib/admin/data";

// Email "pesanan disetujui" (pengganti App\Mail\BookingConfirmed), dikirim lewat API Resend.

/** Alamat situs untuk tautan di email; tidak diambil dari header permintaan agar tidak bisa dipalsukan */
function siteUrl(): string {
  if (process.env.SITE_URL) return process.env.SITE_URL.replace(/\/+$/, "");
  if (process.env.VERCEL_PROJECT_PRODUCTION_URL) return `https://${process.env.VERCEL_PROJECT_PRODUCTION_URL}`;
  return "http://localhost:3000";
}

const escapeHtml = (value: string) =>
  value.replace(/[&<>"']/g, (char) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[char]!);

function html(booking: BookingRow): string {
  const rows: [string, string][] = [
    ["Villa", booking.villa_name],
    ["Lokasi", booking.villa_location],
    ["Check-in", formatStayDate(booking.check_in_date, "long")],
    ["Check-out", formatStayDate(booking.check_out_date, "long")],
    ["Durasi", `${booking.number_of_nights} malam`],
    ["Jumlah tamu", `${booking.number_of_guests} orang`],
    ["Total", rupiah(Number(booking.total_price))],
  ];
  const link = `${siteUrl()}/cek-pesanan?kode=${encodeURIComponent(booking.code)}`;
  // Email tidak memuat stylesheet, jadi semua gaya ditulis langsung
  return `<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Pesanan Anda sudah diproses</title></head>
<body style="margin:0;padding:24px 12px;background:#fbf9f5;font-family:Arial,Helvetica,sans-serif;color:#0d201a;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #ebe2cf;border-radius:16px;"><tr><td style="padding:32px 28px;">
<p style="margin:0;font-family:Georgia,serif;font-size:20px;font-weight:bold;color:#1a382e;">Bali Villa</p>
<h1 style="margin:24px 0 0;font-family:Georgia,serif;font-size:26px;line-height:1.3;color:#1a382e;">Pesanan Anda sudah diproses</h1>
<p style="margin:16px 0 0;font-size:15px;line-height:1.6;">Halo ${escapeHtml(booking.name)}, pesanan Anda telah <strong>disetujui</strong> oleh admin kami.</p>
<div style="margin:24px 0 0;padding:16px;background:#fdf5f1;border:1px solid #f4cdb9;border-radius:12px;">
<p style="margin:0;font-size:12px;color:#4a5f57;">KODE PESANAN</p>
<p style="margin:6px 0 0;font-size:22px;font-weight:bold;letter-spacing:2px;">${escapeHtml(booking.code)}</p></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;font-size:14px;">
${rows
  .map(
    ([name, value]) =>
      `<tr><td style="padding:10px 0;border-bottom:1px solid #f5f0e6;color:#4a5f57;">${name}</td><td align="right" style="padding:10px 0;border-bottom:1px solid #f5f0e6;font-weight:bold;">${escapeHtml(value)}</td></tr>`,
  )
  .join("\n")}
</table>
<p style="margin:28px 0 0;text-align:center;"><a href="${escapeHtml(link)}" style="display:inline-block;padding:14px 28px;background:#1f4337;border-radius:999px;color:#ffffff;font-size:14px;font-weight:bold;text-decoration:none;">Lihat pesanan</a></p>
<p style="margin:16px 0 0;font-size:12px;line-height:1.6;color:#4a5f57;text-align:center;">Untuk membuka pesanan, masukkan email ini beserta kode pesanan di menu Cek Pesanan.</p>
</td></tr></table></body></html>`;
}

/** "not-configured" bila RESEND_API_KEY belum diisi; kegagalan kirim tidak melempar error */
export async function sendBookingConfirmed(booking: BookingRow): Promise<"sent" | "not-configured" | "failed"> {
  const apiKey = process.env.RESEND_API_KEY;
  if (!apiKey) return "not-configured";

  try {
    const response = await fetch("https://api.resend.com/emails", {
      method: "POST",
      headers: { Authorization: `Bearer ${apiKey}`, "Content-Type": "application/json" },
      body: JSON.stringify({
        from: process.env.MAIL_FROM || "Bali Villa <onboarding@resend.dev>",
        to: [booking.email],
        subject: `Pesanan Anda sudah diproses (${booking.code})`,
        html: html(booking),
      }),
      signal: AbortSignal.timeout(10_000),
    });
    if (response.ok) return "sent";
    console.error(`Email konfirmasi gagal (pesanan ${booking.id}): ${response.status} ${await response.text()}`);
  } catch (error) {
    console.error(`Email konfirmasi gagal (pesanan ${booking.id}):`, error instanceof Error ? error.message : error);
  }
  return "failed";
}
