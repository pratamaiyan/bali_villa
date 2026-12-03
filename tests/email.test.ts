import assert from "node:assert/strict";
import { afterEach, test } from "node:test";
import type { BookingRow } from "@/lib/admin/data";
import { sendBookingConfirmed } from "@/lib/email";

// fetch diganti tiruan: tidak ada email atau permintaan yang benar-benar keluar
const realFetch = globalThis.fetch;
afterEach(() => {
  globalThis.fetch = realFetch;
  delete process.env.RESEND_API_KEY;
  delete process.env.SITE_URL;
});

const booking: BookingRow = {
  id: 1,
  code: "BV-7KQ2M9XD",
  name: 'Budi <b>& "Co"</b>',
  email: "tamu@example.com",
  villa_name: "Villa Sawah",
  villa_location: "Ubud, Bali",
  price_per_night: 1_000_000,
  check_in_date: "2027-01-05",
  check_out_date: "2027-01-07",
  number_of_guests: 2,
  number_of_nights: 2,
  total_price: "2000000.00",
  status: "confirmed",
  special_requests: null,
  created_at: "2026-12-01T00:00:00Z",
  updated_at: "2026-12-01T00:00:00Z",
};

function stub(status: number) {
  const sent: { to: string[]; subject: string; html: string }[] = [];
  globalThis.fetch = async (_input, init) => {
    sent.push(JSON.parse(String(init?.body)));
    return new Response("{}", { status });
  };
  return sent;
}

test("tanpa RESEND_API_KEY tidak ada yang dikirim", async () => {
  const sent = stub(200);
  assert.equal(await sendBookingConfirmed(booking), "not-configured");
  assert.equal(sent.length, 0);
});

test("email memuat rincian pesanan dan nama tamu di-escape", async () => {
  process.env.RESEND_API_KEY = "re_uji";
  process.env.SITE_URL = "https://contoh.test/";
  const sent = stub(200);
  assert.equal(await sendBookingConfirmed(booking), "sent");
  const [mail] = sent;
  assert.deepEqual(mail.to, ["tamu@example.com"]);
  assert.equal(mail.subject, "Pesanan Anda sudah diproses (BV-7KQ2M9XD)");
  assert.ok(mail.html.includes("Budi &lt;b&gt;&amp; &quot;Co&quot;&lt;/b&gt;"));
  for (const text of ["05 Januari 2027", "2 malam", "Rp 2.000.000", "https://contoh.test/cek-pesanan?kode=BV-7KQ2M9XD"]) {
    assert.ok(mail.html.includes(text), text);
  }
});

test("penolakan layanan email dilaporkan, tidak melempar error", async (t) => {
  process.env.RESEND_API_KEY = "re_uji";
  stub(403);
  t.mock.method(console, "error", () => {});
  assert.equal(await sendBookingConfirmed(booking), "failed");
});
