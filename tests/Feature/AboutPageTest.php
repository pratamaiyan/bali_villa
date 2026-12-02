<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    /** Teks halaman tanpa tag, spasi dirapatkan (markup Blade memecah kalimat ke beberapa baris). */
    private function text(string $html): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags($html)));
    }

    /**
     * Markup statistik (spasi antartag dibuang): angka yang dihitung naik, salinannya untuk pembaca
     * layar, lalu keterangannya.
     */
    private function stat(string $html, int $value, string $note): bool
    {
        return str_contains(preg_replace('/>\s+</', '><', $html),
            '<span data-count aria-hidden="true">'.$value.'</span><span class="sr-only">'.$value.'</span></span>'
            .'<span class="block text-sm text-palm-900/60">'.$note.'</span>');
    }

    private function villa(array $overrides = []): Villa
    {
        return Villa::create(array_merge([
            'name' => 'Villa Uji '.uniqid(),
            'location' => 'Ubud, Bali',
            'description' => 'Villa untuk pengujian.',
            'price_per_night' => 1000000,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'capacity' => 4,
            'is_active' => true,
        ], $overrides));
    }

    private function review(Villa $villa, int $rating): void
    {
        $booking = Booking::create([
            'name' => 'Tamu',
            'email' => 'tamu@example.com',
            'villa_name' => $villa->name,
            'villa_location' => $villa->location,
            'price_per_night' => $villa->price_per_night,
            'check_in_date' => '2026-10-01',
            'check_out_date' => '2026-10-03',
            'number_of_guests' => 2,
            'number_of_nights' => 2,
            'total_price' => $villa->price_per_night * 2,
            'status' => 'completed',
        ]);
        Review::create(['booking_id' => $booking->id, 'villa_id' => $villa->id, 'rating' => $rating]);
    }

    public function test_numbers_come_from_active_villas_and_reviews(): void
    {
        $ubud = $this->villa(['price_per_night' => 750000]);
        $this->villa(['price_per_night' => 1200000]);
        $this->villa(['location' => 'Seminyak, Bali', 'price_per_night' => 500000]);
        // Nonaktif: tidak dihitung, termasuk harganya yang lebih murah
        $this->villa(['location' => 'Kuta, Bali', 'price_per_night' => 300000, 'is_active' => false]);
        $this->review($ubud, 5);
        $this->review($ubud, 4);

        $html = $this->get(route('about'))->assertOk()->getContent();
        $text = $this->text($html);

        // Angka yang dihitung naik (aria-hidden) diikuti salinannya untuk pembaca layar
        $this->assertTrue($this->stat($html, 3, 'siap dipesan sekarang'), 'jumlah villa aktif');
        $this->assertTrue($this->stat($html, 2, 'Seminyak, Ubud'), 'jumlah kawasan');
        $this->assertStringContainsString('Villa di katalog', $text);
        $this->assertStringContainsString('Rating rata-rata 4.5 dari 2 ulasan tamu yang sudah menginap', $text);
        // Versi ringkas untuk HP lalu versi lengkap untuk layar lebar
        $this->assertStringContainsString('Harga mulai Rp 500 rb Rp 500.000 per villa per malam', $text);
        $this->assertStringContainsString('villa privat di Seminyak dan Ubud,', $text);
        $this->assertStringContainsString('lg:grid-cols-4', $html);

        // Angka karangan dari desain lama sudah tidak ada
        foreach (['500+', '50K+', '95+', 'lebih dari 500 villa'] as $old) {
            $this->assertStringNotContainsString($old, $text);
        }
    }

    public function test_area_cards_link_to_the_villa_list_and_skip_inactive_areas(): void
    {
        $this->villa();
        $this->villa();
        $this->villa(['location' => 'Seminyak, Bali']);
        $this->villa(['location' => 'Kuta, Bali', 'is_active' => false]);
        $this->villa(['location' => 'Canggu, Bali']);

        $html = $this->get(route('about'))->assertOk()->getContent();
        $text = $this->text($html);

        // Kartu berfoto hanya untuk kawasan yang dikenal dan punya villa aktif, urut dari yang terbanyak
        $this->assertStringContainsString('href="'.e(route('villas.index', ['lokasi' => 'Ubud, Bali'])).'"', $html);
        $this->assertStringContainsString('href="'.e(route('villas.index', ['lokasi' => 'Seminyak, Bali'])).'"', $html);
        $this->assertStringNotContainsString('lokasi=Kuta', $html);
        $this->assertStringNotContainsString('Lihat villa di Kuta', $text);
        $this->assertLessThan(strpos($text, 'Lihat villa di Seminyak'), strpos($text, 'Lihat villa di Ubud'));
        $this->assertStringContainsString('2 villa Ubud', $text);
        $this->assertStringContainsString('md:grid-cols-2', $html);

        // Kawasan tanpa foto tetap disebut, dengan tautan ke daftarnya
        $this->assertStringContainsString('Villa juga tersedia di Canggu (1 villa).', $text);
        $this->assertStringContainsString('href="'.e(route('villas.index', ['lokasi' => 'Canggu, Bali'])).'"', $html);
        $this->assertStringContainsString('villa privat di Canggu, Seminyak, dan Ubud,', $text);
    }

    public function test_area_written_two_ways_becomes_one_card_that_links_to_a_search(): void
    {
        $this->villa(['location' => 'Ubud, Bali']);
        $this->villa(['location' => 'Ubud']);

        $html = $this->get(route('about'))->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertSame(1, substr_count($text, 'Lihat villa di Ubud'));
        $this->assertStringContainsString('2 villa Ubud', $text);
        $this->assertStringContainsString('href="'.e(route('villas.index', ['search' => 'Ubud'])).'"', $html);
        $this->assertTrue($this->stat($html, 1, 'Ubud'), 'dua penulisan Ubud dihitung satu kawasan');
    }

    public function test_empty_catalog_shows_no_numbers_or_areas(): void
    {
        $this->villa(['is_active' => false]);

        $html = $this->get(route('about'))->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertStringContainsString('villa privat di Bali,', $text);
        foreach (['Villa di katalog', 'Rating rata-rata', 'Harga mulai', 'Di mana villa kami berada'] as $missing) {
            $this->assertStringNotContainsString($missing, $text);
        }
        // Bagian lain tetap tampil
        $this->assertStringContainsString('Empat langkah, tanpa akun dan tanpa kejutan.', $text);
        $this->assertStringContainsString('Siap menemukan villa impian Anda?', $text);
    }

    public function test_short_price_is_only_used_when_it_stays_exact(): void
    {
        foreach ([
            [1250000, 'Rp 1,25 jt Rp 1.250.000'],
            [2000000, 'Rp 2 jt Rp 2.000.000'],
            [10000000, 'Rp 10 jt Rp 10.000.000'],
            [999000, 'Rp 999 rb Rp 999.000'],
            [1234000, 'Harga mulai Rp 1.234.000 per villa'],
            [450500, 'Harga mulai Rp 450.500 per villa'],
        ] as [$price, $expected]) {
            Villa::query()->delete();
            $this->villa(['price_per_night' => $price]);

            $text = $this->text($this->get(route('about'))->assertOk()->getContent());
            $this->assertStringContainsString($expected, $text, "harga {$price}");
        }
    }

    public function test_rating_is_hidden_until_there_are_reviews(): void
    {
        $this->villa();

        $html = $this->get(route('about'))->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertStringNotContainsString('Rating rata-rata', $text);
        $this->assertStringContainsString('lg:grid-cols-3', $html);
    }

    public function test_team_section_was_removed(): void
    {
        $html = $this->get(route('about'))->assertOk()->getContent();
        $text = $this->text($html);

        // Permintaan pengguna: bagian "Orang-orang di balik Bali Villa" dihapus
        foreach (['di balik Bali Villa', 'Budi Santoso', 'Siti Nurhaliza', 'Ahmad Wijaya', 'Maya Kusuma'] as $gone) {
            $this->assertStringNotContainsString($gone, $text);
        }
        foreach (['manager', 'businesswoman', 'coding', 'blogger'] as $icon) {
            $this->assertStringNotContainsString("image/{$icon}.png", $html);
        }
        $this->assertStringContainsString('href="'.e(route('booking.lookup')).'"', $html);
    }
}
