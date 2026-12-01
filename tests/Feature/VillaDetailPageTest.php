<?php

namespace Tests\Feature;

use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VillaDetailPageTest extends TestCase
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
            'price_per_night' => 850000,
            'bedrooms' => 3,
            'bathrooms' => 2,
            'capacity' => 6,
            'is_active' => true,
        ], $overrides));
    }

    public function test_fact_cards_show_a_short_price_on_phones_only_when_exact(): void
    {
        foreach ([
            [850000, 'Rp 850 rb'],
            [1250000, 'Rp 1,25 jt'],
            [2000000, 'Rp 2 jt'],
        ] as [$price, $short]) {
            $villa = $this->villa(['price_per_night' => $price]);
            $html = $this->get(route('villa.detail', $villa))->assertOk()->getContent();
            $full = 'Rp '.number_format($price, 0, ',', '.');
            $this->assertStringContainsString('<span class="sm:hidden">'.$short.'</span><span class="hidden sm:inline">'.$full.'</span>', $html, "harga {$price}");
        }

        // Tidak bisa diringkas tanpa membulatkan: harga lengkap saja
        $villa = $this->villa(['price_per_night' => 1234500]);
        $html = $this->get(route('villa.detail', $villa))->assertOk()->getContent();
        $this->assertStringNotContainsString('<span class="sm:hidden">', $html);
        $this->assertStringContainsString('Tamu maksimal 6', $this->text($html));
        $this->assertStringContainsString('Per malam Rp 1.234.500', $this->text($html));
    }

    public function test_related_villas_use_the_shared_card(): void
    {
        $villa = $this->villa(['name' => 'Villa Utama']);
        $other = $this->villa(['name' => 'Villa Tetangga', 'price_per_night' => 1500000]);

        $html = $this->get(route('villa.detail', $villa))->assertOk()->getContent();
        $text = $this->text($html);

        // Foto villa utama dan foto kartu lain masing-masing punya penanda transisinya sendiri
        $this->assertSame(1, substr_count($html, 'data-villa-photo="'.$villa->id.'"'));
        $this->assertSame(1, substr_count($html, 'data-villa-photo="'.$other->id.'"'));
        $this->assertStringContainsString('Villa Tetangga Ubud · 3 kamar tidur · 6 tamu Mulai Rp 1.500.000 / malam Lihat villa Villa Tetangga', $text);
        $this->assertStringContainsString('Belum ada ulasan', $text);
    }
}
