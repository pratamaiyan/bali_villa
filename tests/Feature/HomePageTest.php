<?php

namespace Tests\Feature;

use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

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

    public function test_hero_has_three_photos_with_markers_and_one_button(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(3, preg_match_all('/\sdata-slide[\s>]/', $html));
        $this->assertSame(1, preg_match_all('/\sdata-slide\s+data-active[\s>]/', $html));
        $this->assertSame(3, preg_match_all('/data-dot="\d"/', $html));
        $this->assertMatchesRegularExpression('/data-dot="0"[^>]*aria-current="true"/', $html);
        $this->assertStringContainsString('Menginap di tempat yang membuat Bali terasa seperti rumah.', $this->text($html));
        $this->assertStringContainsString('Jelajahi villa', $this->text($html));
        // Paragraf di bawah judul sudah dihapus atas permintaan pengguna
        $this->assertStringNotContainsString('hitungan menit', $html);
    }

    public function test_area_tiles_come_from_active_villas(): void
    {
        $this->villa();
        $this->villa();
        $this->villa(['location' => 'Seminyak, Bali']);
        $this->villa(['location' => 'Kuta, Bali', 'is_active' => false]);
        $this->villa(['location' => 'Canggu, Bali']);

        $html = $this->get('/')->assertOk()->getContent();
        $text = $this->text($html);

        // Kawasan berfoto yang punya villa aktif, urut dari yang terbanyak, lalu ubin semua villa
        $this->assertStringContainsString('Ubud 2 villa Seminyak 1 villa Semua villa 4 villa', $text);
        $this->assertStringNotContainsString('lokasi=Kuta', $html);
        $this->assertStringContainsString('href="'.e(route('villas.index', ['lokasi' => 'Ubud, Bali'])).'"', $html);
        $this->assertStringContainsString('md:grid-cols-3', $html);
        $this->assertStringContainsString('Lihat semua 4 villa', $text);
    }

    public function test_featured_cards_show_real_prices_and_link_to_the_villa(): void
    {
        $villa = $this->villa(['name' => 'Villa Sawah', 'bedrooms' => 3, 'price_per_night' => 1750000]);

        $html = $this->get('/')->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertStringContainsString('Villa Sawah 3 kamar tidur · Ubud Mulai Rp 1.750.000 / malam', $text);
        $this->assertStringContainsString('href="'.route('villa.detail', $villa->id).'"', $html);
        // Foto kartu ikut berpindah ke halaman detail saat transisi halaman
        $this->assertStringContainsString('data-villa-photo="'.$villa->id.'"', $html);
        // Tanpa ulasan: tidak ada bintang dan judulnya tidak mengklaim rating
        $this->assertStringContainsString('Villa terbaru di katalog kami', $text);
        $this->assertStringNotContainsString('★', $text);
    }

    public function test_heading_and_stars_appear_once_a_villa_has_reviews(): void
    {
        $this->villa(['name' => 'Villa Pantai', 'rating' => 4.8, 'review_count' => 12]);

        $text = $this->text($this->get('/')->assertOk()->getContent());

        $this->assertStringContainsString('Villa dengan rating tertinggi dari tamu', $text);
        $this->assertStringContainsString('2 kamar tidur · Ubud · ★ 4.8', $text);
    }

    public function test_empty_catalog_shows_direction_instead_of_tiles(): void
    {
        $this->villa(['is_active' => false]);

        $html = $this->get('/')->assertOk()->getContent();
        $text = $this->text($html);

        $this->assertStringNotContainsString('Semua villa', $text);
        $this->assertStringNotContainsString('Lihat semua', $text);
        $this->assertStringContainsString('Belum ada villa yang bisa dipesan saat ini.', $text);
        $this->assertStringContainsString('href="'.route('contact').'"', $html);
    }

    public function test_navbar_marks_the_current_page(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/href="'.preg_quote(url('/'), '/').'"\s+aria-current="page"/', $html);

        $html = $this->get(route('about'))->getContent();
        $this->assertMatchesRegularExpression('/href="'.preg_quote(url('/about'), '/').'"\s+aria-current="page"/', $html);
        $this->assertDoesNotMatchRegularExpression('/href="'.preg_quote(url('/'), '/').'"\s+aria-current="page"/', $html);
    }
}
