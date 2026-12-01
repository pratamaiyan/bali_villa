<?php

namespace Tests\Feature;

use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_address_shows_the_site_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman ini tidak ditemukan.')
            ->assertSee('href="'.route('villas.index').'"', false)
            // Navbar dan footer situs ikut tampil
            ->assertSee('Cek Pesanan')
            ->assertSee('Semua hak dilindungi.');
    }

    public function test_inactive_villa_shows_the_same_404_page(): void
    {
        $villa = Villa::create([
            'name' => 'Villa Lama',
            'location' => 'Ubud, Bali',
            'description' => 'Villa yang sudah dinonaktifkan.',
            'price_per_night' => 900000,
            'bedrooms' => 1,
            'bathrooms' => 1,
            'capacity' => 2,
            'is_active' => false,
        ]);

        $this->get(route('villa.detail', $villa))
            ->assertNotFound()
            ->assertSee('Halaman ini tidak ditemukan.')
            ->assertDontSee('Villa Lama');
    }
}
