<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /**
     * Teks yang terlihat di halaman: tanpa script/style dari layout, tanpa tag, spasi dirapatkan
     * (markup Blade memecah kalimat ke beberapa baris).
     */
    private function text(string $html): string
    {
        $html = preg_replace('#<(script|style)\b.*?</\1>#si', '', $html);

        return trim(preg_replace('/\s+/u', ' ', strip_tags($html)));
    }

    /** Teks halaman kontak pada jam tertentu di Bali (WITA). */
    private function at(string $baliTime): string
    {
        Carbon::setTestNow(Carbon::parse($baliTime, 'Asia/Makassar'));

        return $this->text($this->get(route('contact'))->assertOk()->getContent());
    }

    public function test_office_status_follows_bali_time(): void
    {
        // Selasa 1 Desember 2026
        $this->assertStringContainsString('Kantor buka sekarang · sampai 18.00 WITA', $this->at('2026-12-01 10:00'));
        $this->assertStringContainsString('Kantor buka sekarang', $this->at('2026-12-01 17:59'));
        $this->assertStringContainsString('Kantor sedang tutup · buka lagi besok pukul 09.00 WITA', $this->at('2026-12-01 18:00'));
        // Senin pagi sebelum buka
        $this->assertStringContainsString('buka lagi hari ini pukul 09.00 WITA', $this->at('2026-12-07 07:00'));
        // Jumat malam: Sabtu buka lebih siang
        $this->assertStringContainsString('buka lagi besok pukul 10.00 WITA', $this->at('2026-12-04 20:00'));
        // Sabtu sore: Minggu tutup, jadi buka lagi Senin
        $this->assertStringContainsString('buka lagi Senin pukul 09.00 WITA', $this->at('2026-12-05 16:30'));
        $this->assertStringContainsString('buka lagi besok pukul 09.00 WITA', $this->at('2026-12-06 12:00'));
    }

    public function test_status_uses_bali_time_not_the_server_timezone(): void
    {
        // 01.30 UTC = 09.30 WITA (Selasa): kantor sudah buka walau jam server masih dini hari
        Carbon::setTestNow(Carbon::parse('2026-12-01 01:30', 'UTC'));

        $text = $this->text($this->get(route('contact'))->assertOk()->getContent());
        $this->assertStringContainsString('Kantor buka sekarang · sampai 18.00 WITA', $text);
    }

    public function test_hours_mark_today(): void
    {
        $this->assertStringContainsString('Senin – Jumat Hari ini 09.00 – 18.00 Sabtu 10.00 – 16.00 Minggu Tutup Tamu yang sedang menginap 24 jam', $this->at('2026-12-01 10:00'));
        $this->assertStringContainsString('Senin – Jumat 09.00 – 18.00 Sabtu 10.00 – 16.00 Minggu Hari ini Tutup', $this->at('2026-12-06 10:00'));
    }

    public function test_contact_channels_are_links(): void
    {
        $html = $this->get(route('contact'))->assertOk()->getContent();

        $this->assertStringContainsString('href="https://wa.me/6281234567890?text=', $html);
        $this->assertStringContainsString('href="mailto:info@balivilla.com"', $html);
        $this->assertStringContainsString('href="tel:+62361999888"', $html);
        $this->assertStringContainsString('href="https://www.google.com/maps/search/?api=1&amp;query=Jalan%20Raya%20Ubud', $html);
        $this->assertStringContainsString('<iframe src="https://www.openstreetmap.org/export/embed.html?', $html);
        $this->assertStringContainsString('href="'.route('booking.lookup').'"', $html);
        // Pembuka hanya berisi judul dan dua tombol; tombol "Kirim pesan" langsung menuju form
        $hero = substr($html, strpos($html, '<!-- Pembuka'), strpos($html, '<!-- Form') - strpos($html, '<!-- Pembuka'));
        $this->assertSame(['Hubungi Kami', 'Kirim pesan', 'Chat WhatsApp'], array_values(array_filter(array_map('trim', explode("\n", strip_tags($hero))))));
        $this->assertStringContainsString('href="#kirim-pesan"', $hero);
        $this->assertMatchesRegularExpression('/<div id="kirim-pesan"[^>]*>\s*<form method="POST"/', $html);
    }

    public function test_only_pages_ending_in_a_band_have_the_footer_flush_against_it(): void
    {
        foreach (['contact'] as $route) {
            $this->assertStringContainsString('<footer class="bg-palm-950 text-sand-100">', $this->get(route($route))->getContent(), $route);
        }

        foreach (['home', 'about', 'booking.lookup', 'villas.index'] as $route) {
            $this->assertStringContainsString('<footer class="bg-palm-950 text-sand-100 mt-24">', $this->get(route($route))->getContent(), $route);
        }
    }

    public function test_link_can_preselect_a_subject(): void
    {
        $html = $this->get(route('contact', ['subjek' => 'complaint']))->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/value="complaint"[^>]*\schecked\s/', $html);
        $this->assertSame(1, preg_match_all('/name="subject"[^>]*\schecked\s/', $html));
        $this->assertStringContainsString('Sertakan kode pesanan (BV-…) dan ceritakan apa yang terjadi.', $html);

        // Subjek tak dikenal (atau berupa array) diabaikan, halaman tetap terbuka
        foreach (['subjek=hack', 'subjek[]=booking'] as $query) {
            $html = $this->get(route('contact').'?'.$query)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/name="subject"[^>]*\schecked\s/', $html);
        }

        // "Kode hilang?" di Cek Pesanan langsung memilih subjek pemesanan
        $this->get(route('booking.lookup'))->assertOk()
            ->assertSee('href="'.route('contact', ['subjek' => 'booking']).'#kirim-pesan"', false);
    }

    public function test_sent_message_replaces_the_form_with_a_confirmation(): void
    {
        $html = $this->followingRedirects()->post(route('contact.store'), [
            'name' => 'Ni Luh Ayu',
            'email' => 'ayu@example.com',
            'subject' => 'booking',
            'message' => 'Apakah ada villa untuk enam orang di Ubud?',
        ])->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertStringContainsString('Pesan Anda sudah kami terima.', $text);
        $this->assertStringContainsString('Terima kasih, Ni Luh Ayu. Balasan kami kirim ke ayu@example.com dalam satu hari kerja.', $text);
        $this->assertStringNotContainsString('name="message"', $html);
        // Tidak ada toast ganda dari flash (layouts/_flash)
        $this->assertStringNotContainsString("new CustomEvent('showToast'", $html);

        // Kunjungan berikutnya kembali menampilkan form
        $this->get(route('contact'))->assertOk()->assertSee('name="message"', false)->assertDontSee('Pesan Anda sudah kami terima.');
    }

    public function test_invalid_message_keeps_input_and_focuses_the_first_bad_field(): void
    {
        $html = $this->followingRedirects()->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'email' => 'bukan-email',
            'subject' => 'partnership',
            'message' => 'Saya punya villa di Canggu dan ingin bekerja sama.',
        ])->assertOk()->getContent();

        $this->assertStringContainsString('Format email tidak valid.', $html);
        $this->assertMatchesRegularExpression('/id="c-email"[^>]*\sautofocus\s/', $html);
        $this->assertSame(1, substr_count($html, 'autofocus'));
        $this->assertStringContainsString('value="Budi Santoso"', $html);
        $this->assertStringContainsString('Saya punya villa di Canggu dan ingin bekerja sama.</textarea>', $html);
        $this->assertMatchesRegularExpression('/value="partnership"[^>]*\schecked\s/', $html);
    }

    public function test_faq_matches_how_booking_works(): void
    {
        $html = $this->get(route('contact'))->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertStringContainsString('Perlu membuat akun untuk memesan? Tidak.', $text);
        $this->assertStringContainsString('Bisakah mengubah tanggal atau jumlah tamu? Belum bisa dilakukan sendiri.', $text);
        $this->assertStringContainsString('id="faq"', $html);

        // Klaim lama yang tidak sesuai aplikasi atau saling bertentangan sudah hilang
        foreach (['50%', '24/7', '08:00-22:00 WIB', 'daily cleaning', 'kebijakan privasi'] as $old) {
            $this->assertStringNotContainsString($old, $text);
        }
        $this->assertStringNotContainsString('name="agree"', $html);

        // Tautan FAQ di footer menuju bagian ini
        $this->assertStringContainsString('href="'.url('/contact').'#faq"', $html);
    }
}
