<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Villa Uji',
            'location' => 'Ubud',
            'description' => 'Villa untuk pengujian.',
            'price_per_night' => '1000000',
            'bedrooms' => '2',
            'bathrooms' => '1',
            'capacity' => '4',
            'amenities' => 'WiFi, AC',
            'rules' => '',
            'cancellation_policy' => '',
            'image_url' => '',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_admin_login_is_rate_limited(): void
    {
        $admin = $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'salah'])
                ->assertSessionHasErrors('email');
        }

        // Password yang benar pun ditahan sampai batas waktunya lewat
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertTooManyRequests();
        $this->assertGuest();

        $this->travel(61)->seconds();

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_create_and_update_villa(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.villa.store'), $this->payload())
            ->assertRedirect(route('admin.villas'))->assertSessionHas('success');
        $villa = Villa::sole();

        $this->put(route('admin.villa.update', $villa), $this->payload(['name' => 'Villa Baru', 'is_active' => '0']))
            ->assertRedirect(route('admin.villas'))->assertSessionHas('success');

        $this->assertSame('Villa Baru', $villa->fresh()->name);
        $this->assertFalse((bool) $villa->fresh()->is_active);
    }

    public function test_empty_villa_form_reports_errors_per_field(): void
    {
        $this->actingAs($this->admin());
        $empty = array_fill_keys(array_keys($this->payload()), '');

        $this->post(route('admin.villa.store'), $empty)
            ->assertSessionHasErrors([
                'name' => 'Nama villa harus diisi',
                'location' => 'Lokasi villa harus diisi',
                'description' => 'Deskripsi villa harus diisi',
                'price_per_night' => 'Harga per malam harus diisi',
                'bedrooms' => 'Jumlah kamar tidur harus diisi',
                'bathrooms' => 'Jumlah kamar mandi harus diisi',
                'capacity' => 'Kapasitas tamu harus diisi',
            ])
            ->assertSessionMissing('error');

        $this->assertDatabaseCount('villas', 0);
    }

    public function test_invalid_villa_update_keeps_old_data_and_uses_indonesian_messages(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.villa.store'), $this->payload());
        $villa = Villa::sole();

        $this->put(route('admin.villa.update', $villa), $this->payload([
            'name' => str_repeat('a', 256),
            'location' => str_repeat('a', 256),
            'price_per_night' => '-1',
            'bedrooms' => '0',
            'bathrooms' => 'dua',
            'capacity' => '1.5',
            'image_url' => 'bukan-url',
            'is_active' => 'mungkin',
        ]))->assertSessionHasErrors([
            'name' => 'Nama villa maksimal 255 karakter',
            'location' => 'Lokasi villa maksimal 255 karakter',
            'price_per_night' => 'Harga per malam tidak boleh negatif',
            'bedrooms' => 'Jumlah kamar tidur minimal 1',
            'bathrooms' => 'Jumlah kamar mandi harus berupa angka bulat',
            'capacity' => 'Kapasitas tamu harus berupa angka bulat',
            'image_url' => 'URL gambar tidak valid',
            'is_active' => 'Status villa tidak valid',
        ]);

        $this->assertSame('Villa Uji', $villa->fresh()->name);
    }

    public function test_villa_form_displays_errors_and_keeps_input(): void
    {
        $this->actingAs($this->admin());

        $this->from(route('admin.villa.create'))
            ->followingRedirects()
            ->post(route('admin.villa.store'), $this->payload(['name' => '', 'location' => 'Canggu']))
            ->assertOk()
            ->assertSee('Periksa kembali isian yang ditandai.')
            ->assertSee('Nama villa harus diisi')
            ->assertSee('value="Canggu"', false)
            // Kebijakan pembatalan yang kosong tidak boleh memunculkan pilihan kosong tambahan
            ->assertDontSee('<option value="" selected>', false);
    }
}
