<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Landing page versi branch landing-baru (mengikuti gambar referensi, dengan data asli). */
class HomePageTest extends TestCase
{
    use RefreshDatabase;

    /** Teks yang terlihat: tanpa script/style, tanpa tag, spasi dirapatkan. */
    private function text(string $html): string
    {
        $html = preg_replace('#<(script|style)\b.*?</\1>#si', '', $html);

        return trim(preg_replace('/\s+/u', ' ', strip_tags($html)));
    }

    private function villa(array $overrides = []): Villa
    {
        return Villa::create(array_merge([
            'name' => 'Villa Uji '.uniqid(),
            'location' => 'Ubud, Bali',
            'description' => 'Villa untuk pengujian.',
            'price_per_night' => 1250000,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'capacity' => 4,
            'is_active' => true,
        ], $overrides));
    }

    private function review(Villa $villa, int $rating, string $comment, string $guest = 'Sari Dewi'): void
    {
        $booking = Booking::create([
            'name' => $guest, 'email' => 'tamu@example.com', 'villa_name' => $villa->name, 'villa_location' => $villa->location,
            'price_per_night' => $villa->price_per_night, 'check_in_date' => '2026-10-01', 'check_out_date' => '2026-10-03',
            'number_of_guests' => 2, 'number_of_nights' => 2, 'total_price' => $villa->price_per_night * 2, 'status' => 'completed',
        ]);
        Review::create(['booking_id' => $booking->id, 'villa_id' => $villa->id, 'rating' => $rating, 'comment' => $comment]);
    }

    public function test_hero_search_sends_real_villa_filters(): void
    {
        $this->villa();
        $this->villa(['location' => 'Seminyak, Bali']);
        $this->villa(['location' => 'Kuta, Bali', 'is_active' => false]);

        $html = $this->get('/')->assertOk()->getContent();
        $form = substr($html, strpos($html, '<form id="cari-villa"'));
        $form = substr($form, 0, strpos($form, '</form>'));

        $this->assertStringContainsString('action="'.route('villas.index').'"', $form);
        $this->assertStringContainsString('method="GET"', $form);
        // Lokasi aktif saja, dengan nilai persis seperti di database
        $this->assertStringContainsString('<option value="Ubud, Bali">Ubud</option>', $form);
        $this->assertStringContainsString('<option value="Seminyak, Bali">Seminyak</option>', $form);
        $this->assertStringNotContainsString('Kuta', $form);
        // Harga dan rating memakai nilai yang dikenali VillaController
        foreach (['name="harga"', 'value="0-500"', 'value="2000+"', 'name="rating"', 'value="4"'] as $needle) {
            $this->assertStringContainsString($needle, $form);
        }
        // Tidak ada kolom tanggal: belum ada pengecekan ketersediaan
        $this->assertStringNotContainsString('type="date"', $form);
        $this->assertStringContainsString('Sewa villa privat di Bali', $this->text($html));
    }

    public function test_stats_use_real_numbers_and_hide_rating_without_reviews(): void
    {
        $this->villa();
        $this->villa(['location' => 'Seminyak, Bali']);

        $text = $this->text($this->get('/')->assertOk()->getContent());

        $this->assertStringContainsString('Villa aktif 2 siap dipesan sekarang', $text);
        $this->assertStringContainsString('Kawasan 2 Seminyak, Ubud', $text);
        $this->assertStringNotContainsString('Rating rata-rata', $text);
        foreach (['30+', '100k', 'worldwide', 'Years of service'] as $invented) {
            $this->assertStringNotContainsString($invented, $text);
        }
    }

    public function test_area_tiles_use_bento_only_for_four_tiles(): void
    {
        $this->villa();
        $this->villa(['location' => 'Seminyak, Bali']);
        $this->villa(['location' => 'Kuta, Bali']);

        $html = $this->get('/')->assertOk()->getContent();
        $text = $this->text($html);
        $this->assertStringContainsString('Ubud 1 villa', $text);
        $this->assertStringContainsString('Semua villa 3 villa di Kuta, Seminyak, dan Ubud', $text);
        $this->assertStringContainsString('md:grid-rows-2', $html);
        $this->assertStringContainsString('href="'.e(route('villas.index', ['lokasi' => 'Kuta, Bali'])).'"', $html);

        // Dua ubin (satu kawasan + semua villa): berjajar biasa
        Villa::query()->delete();
        $this->villa();
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('md:h-[32rem] md:grid-cols-3 md:grid-rows-2', $html);
        $this->assertStringContainsString('md:grid-cols-2', $html);
    }

    public function test_top_villas_and_testimonials_come_from_the_database(): void
    {
        $villa = $this->villa(['name' => 'Villa Sawah', 'price_per_night' => 1750000, 'rating' => 4.5, 'review_count' => 2]);
        $this->review($villa, 5, 'Kolamnya bersih dan stafnya ramah.');

        $html = $this->get('/')->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertStringContainsString('Villa Sawah', $text);
        $this->assertStringContainsString('Mulai Rp 1.750.000 / malam', $text);
        $this->assertStringContainsString('data-villa-photo="'.$villa->id.'"', $html);
        $this->assertStringContainsString('href="'.route('villa.detail', $villa->id).'"', $html);
        // Ulasan asli sebagai testimoni
        $this->assertStringContainsString('Sari Dewi Villa Sawah “Kolamnya bersih dan stafnya ramah.”', $text);
        $this->assertStringContainsString('Rating rata-rata 5.0 dari 1 ulasan tamu', $text);
    }

    public function test_empty_catalog_hides_stats_tiles_villas_and_testimonials(): void
    {
        $this->villa(['is_active' => false]);

        $html = $this->get('/')->assertOk()->getContent();
        $text = $this->text($html);

        foreach (['Villa aktif', 'Kawasan villa kami', 'data-carousel="villa"', 'Kata tamu kami'] as $missing) {
            $this->assertStringNotContainsString($missing, str_contains($missing, '=') ? $html : $text);
        }
        // Kolom cari dan form kontak tetap ada
        $this->assertStringContainsString('<form id="cari-villa"', $html);
        $this->assertStringContainsString('action="'.route('contact.store').'"', $html);
    }

    public function test_contact_form_on_home_keeps_input_after_validation_error(): void
    {
        $html = $this->followingRedirects()->from('/')->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'email' => 'bukan-email',
            'subject' => 'booking',
            'message' => 'Apakah villa di Ubud masih tersedia?',
        ])->assertOk()->getContent();

        $this->assertStringContainsString('Format email tidak valid.', $html);
        $this->assertMatchesRegularExpression('/id="k-email"[^>]*\sautofocus\s/', $html);
        $this->assertStringContainsString('value="Budi Santoso"', $html);
        $this->assertStringContainsString('<option value="booking" selected>', $html);
    }

    public function test_navbar_marks_the_current_page(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/href="'.preg_quote(url('/'), '/').'"\s+aria-current="page"/', $html);
    }
}
