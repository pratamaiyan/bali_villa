<?php

namespace Tests\Feature;

use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VillaPhotoTest extends TestCase
{
    use RefreshDatabase;

    private function photo(?string $url): Villa
    {
        return new Villa(['image_url' => $url]);
    }

    public function test_pexels_originals_are_requested_at_the_needed_width(): void
    {
        // Foto asli Pexels tanpa parameter bisa 7952 x 5304 piksel (9 MB)
        $villa = $this->photo('https://images.pexels.com/photos/2476632/pexels-photo-2476632.jpeg');

        $this->assertSame('https://images.pexels.com/photos/2476632/pexels-photo-2476632.jpeg?auto=compress&cs=tinysrgb&w=800', $villa->photoUrl(800));

        // Ukuran lama di URL diganti, bukan ditambah
        $villa = $this->photo('https://images.pexels.com/photos/1/a.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2');
        $this->assertSame('https://images.pexels.com/photos/1/a.jpeg?auto=compress&cs=tinysrgb&w=480', $villa->photoUrl(480));
    }

    public function test_unsplash_urls_keep_their_other_parameters(): void
    {
        $villa = $this->photo('https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=500&h=300&fit=crop');
        $this->assertSame('https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?fit=crop&auto=format&q=70&w=1200', $villa->photoUrl(1200));

        $villa = $this->photo('https://images.unsplash.com/photo-1766937754720-4d30de201fd1?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        $this->assertSame(
            'https://images.unsplash.com/photo-1766937754720-4d30de201fd1?q=70&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&w=800',
            $villa->photoUrl(800),
        );
        $this->assertSame(
            $villa->photoUrl(480).' 480w, '.$villa->photoUrl(800).' 800w',
            $villa->photoSrcset([480, 800]),
        );
    }

    public function test_other_sites_and_empty_values_are_left_alone(): void
    {
        $villa = $this->photo('https://example.com/foto/villa.jpg?w=200');
        $this->assertSame('https://example.com/foto/villa.jpg?w=200', $villa->photoUrl(800));
        $this->assertNull($villa->photoSrcset([480, 800]));

        foreach ([null, '', '   '] as $empty) {
            $this->assertNull($this->photo($empty)->photoUrl(800));
            $this->assertNull($this->photo($empty)->photoSrcset([480]));
        }
    }

    public function test_villa_pages_use_resized_photos(): void
    {
        $base = ['location' => 'Ubud, Bali', 'description' => 'Villa uji.', 'price_per_night' => 850000, 'bedrooms' => 2, 'bathrooms' => 1, 'capacity' => 4, 'is_active' => true];
        $pexels = Villa::create($base + ['name' => 'Villa Pexels', 'image_url' => 'https://images.pexels.com/photos/2476632/pexels-photo-2476632.jpeg']);
        $other = Villa::create($base + ['name' => 'Villa Lain', 'image_url' => 'https://example.com/villa.jpg']);

        $list = $this->get(route('villas.index'))->assertOk()->getContent();
        // Kartu: foto 800px dengan pilihan ukuran; foto asli tidak pernah dimuat
        $this->assertStringContainsString('src="https://images.pexels.com/photos/2476632/pexels-photo-2476632.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=800"', $list);
        $this->assertStringContainsString('pexels-photo-2476632.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=480 480w', $list);
        $this->assertStringNotContainsString('pexels-photo-2476632.jpeg"', $list);
        // Situs lain: src apa adanya, tanpa srcset
        $this->assertMatchesRegularExpression('#<img src="https://example.com/villa.jpg"\s+alt=""#', $list);

        $detail = $this->get(route('villa.detail', $pexels))->assertOk()->getContent();
        $this->assertStringContainsString('src="https://images.pexels.com/photos/2476632/pexels-photo-2476632.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1600"', $detail);
        $this->assertStringContainsString('w=2000 2000w', $detail);
        $this->assertStringNotContainsString('pexels-photo-2476632.jpeg"', $detail);

        $this->get(route('villa.detail', $other))->assertOk()->assertSee('src="https://example.com/villa.jpg"', false);
    }
}
