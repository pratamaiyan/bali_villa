<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Review;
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

    private function review(Villa $villa, int $rating, string $guest = 'Sari Dewi'): void
    {
        $booking = Booking::create([
            'name' => $guest, 'email' => 'tamu@example.com', 'villa_name' => $villa->name, 'villa_location' => $villa->location,
            'price_per_night' => $villa->price_per_night, 'check_in_date' => '2026-10-01', 'check_out_date' => '2026-10-03',
            'number_of_guests' => 2, 'number_of_nights' => 2, 'total_price' => $villa->price_per_night * 2, 'status' => 'completed',
        ]);
        Review::create(['booking_id' => $booking->id, 'villa_id' => $villa->id, 'rating' => $rating, 'comment' => 'Menginap dengan nyaman.']);
    }

    public function test_ratings_are_written_out_without_star_icons(): void
    {
        $star = 'M9.05 2.93';
        $villa = $this->villa(['name' => 'Villa Utama']);
        $this->review($villa, 5, 'Sari Dewi');
        $this->review($villa, 4, 'Made Arta');
        $other = $this->villa(['name' => 'Villa Tetangga']);
        $this->review($other, 5);

        $html = $this->get(route('villa.detail', $villa))->assertOk()->getContent();
        $text = $this->text($html);

        // Permintaan pengguna: tidak ada ikon bintang di halaman villa; angkanya ditulis sebagai teks
        $this->assertStringNotContainsString($star, $html);
        $this->assertStringContainsString('Rating 4.5 dari 2 ulasan', $text);
        $this->assertStringContainsString('4.5 dari 5 · 2 ulasan', $text);
        $this->assertStringContainsString('Sari Dewi', $text);
        $this->assertStringContainsString('Rating 5/5', $text);
        $this->assertStringContainsString('Rating 4/5', $text);
        // Kartu "Villa lainnya": angka di lencana foto, jumlah ulasan di bawahnya
        $this->assertStringContainsString('Rating 5.0 1 ulasan Villa Tetangga', $text);

        $list = $this->get(route('villas.index'))->assertOk()->getContent();
        $this->assertStringNotContainsString($star, $list);
        $this->assertStringContainsString('Rating 4.5 2 ulasan Villa Utama', $this->text($list));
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
