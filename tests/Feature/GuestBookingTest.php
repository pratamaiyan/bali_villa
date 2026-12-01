<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class GuestBookingTest extends TestCase
{
    use RefreshDatabase;

    private function villa(array $overrides = []): Villa
    {
        return Villa::create(array_merge([
            'name' => 'Villa Uji',
            'location' => 'Ubud',
            'description' => 'Villa untuk pengujian.',
            'price_per_night' => 1000000,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'capacity' => 4,
            'is_active' => true,
        ], $overrides));
    }

    private function payload(Villa $villa, array $overrides = []): array
    {
        return array_merge([
            'villa_id' => $villa->id,
            'name' => 'Sari Dewi',
            'email' => 'Tamu@Example.com',
            'check_in_date' => now()->addDays(5)->format('Y-m-d'),
            'check_out_date' => now()->addDays(8)->format('Y-m-d'),
            'number_of_guests' => 2,
        ], $overrides);
    }

    private function booking(array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'name' => 'Sari Dewi',
            'email' => 'tamu@example.com',
            'villa_name' => 'Villa Uji',
            'villa_location' => 'Ubud',
            'price_per_night' => 1000000,
            'check_in_date' => '2026-01-01',
            'check_out_date' => '2026-01-03',
            'number_of_guests' => 2,
            'number_of_nights' => 2,
            'total_price' => 2000000,
            'status' => 'pending',
        ], $overrides));
    }

    private function open(Booking $booking): void
    {
        $this->post(route('booking.lookup.submit'), ['email' => $booking->email, 'code' => $booking->code])
            ->assertRedirect(route('booking.show', $booking));
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    public function test_guest_can_browse_villas_without_login(): void
    {
        $villa = $this->villa();

        $this->get(route('villas.index'))->assertOk()->assertSee('Villa Uji');
        $this->get(route('villa.detail', $villa))->assertOk()
            ->assertSeeInOrder(['name="name"', 'name="email"'], false)
            ->assertDontSee('name="price_per_night"', false);
    }

    public function test_guest_books_with_name_and_email(): void
    {
        $villa = $this->villa();

        $response = $this->post(route('booking.store'), $this->payload($villa));

        $booking = Booking::sole();
        $response->assertRedirect(route('booking.show', $booking));
        $this->assertNull($booking->user_id);
        $this->assertSame('Sari Dewi', $booking->name);
        $this->assertSame('tamu@example.com', $booking->email);
        $this->assertMatchesRegularExpression('/^BV-[2-9A-HJ-NP-Z]{8}$/', $booking->code);
        $this->assertSame(3, (int) $booking->number_of_nights);
        $this->assertSame(3000000.0, (float) $booking->total_price);

        $this->get(route('booking.show', $booking))->assertOk()->assertSee($booking->code)->assertSee('Sari Dewi');
    }

    public function test_price_and_villa_name_come_from_database(): void
    {
        $villa = $this->villa();

        $this->post(route('booking.store'), $this->payload($villa, [
            'price_per_night' => 0,
            'villa_name' => 'Palsu',
        ]));

        $booking = Booking::sole();
        $this->assertSame('Villa Uji', $booking->villa_name);
        $this->assertSame(1000000.0, (float) $booking->price_per_night);
    }

    public function test_booking_validation(): void
    {
        $villa = $this->villa();
        $inactive = $this->villa(['name' => 'Tutup', 'is_active' => false]);

        $this->post(route('booking.store'), $this->payload($villa, ['name' => '']))->assertSessionHasErrors('name');
        $this->post(route('booking.store'), $this->payload($villa, ['name' => str_repeat('a', 101)]))->assertSessionHasErrors('name');
        $this->post(route('booking.store'), $this->payload($villa, ['email' => '']))->assertSessionHasErrors('email');
        $this->post(route('booking.store'), $this->payload($villa, ['number_of_guests' => 9]))->assertSessionHasErrors('number_of_guests');
        $this->post(route('booking.store'), $this->payload($inactive))->assertSessionHasErrors('villa_id');
        $this->get(route('villa.detail', $inactive))->assertNotFound();

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_is_closed_until_email_and_code_match(): void
    {
        $booking = $this->booking();

        $this->get(route('booking.show', $booking))
            ->assertRedirect(route('booking.lookup', ['kode' => $booking->code]));
        $this->post(route('booking.cancel', $booking))->assertRedirect();
        $this->assertSame('pending', $booking->fresh()->status);

        $this->post(route('booking.lookup.submit'), ['email' => 'lain@example.com', 'code' => $booking->code])
            ->assertSessionHasErrors('code');

        // Huruf kecil dan tanpa awalan "BV-" tetap diterima
        $this->post(route('booking.lookup.submit'), [
            'email' => 'TAMU@example.com',
            'code' => ' '.strtolower(substr($booking->code, 3)).' ',
        ])->assertRedirect(route('booking.show', $booking));

        $this->get(route('booking.show', $booking))->assertOk()->assertSee('Villa Uji');
    }

    public function test_access_to_one_booking_does_not_open_another(): void
    {
        $mine = $this->booking();
        $other = $this->booking(['email' => 'lain@example.com']);

        $this->open($mine);

        $this->get(route('booking.show', $other))->assertRedirect();
    }

    public function test_lookup_is_rate_limited(): void
    {
        $data = ['email' => 'tamu@example.com', 'code' => 'BV-22222222'];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('booking.lookup.submit'), $data)->assertRedirect();
        }

        $this->post(route('booking.lookup.submit'), $data)->assertTooManyRequests();
    }

    public function test_booking_page_writes_dates_in_indonesian(): void
    {
        // Locale aplikasi "en"; halaman tamu tetap memakai nama hari dan bulan Indonesia
        $booking = $this->booking(['check_in_date' => '2026-12-20', 'check_out_date' => '2026-12-23', 'number_of_nights' => 3]);
        $this->open($booking);

        $this->get(route('booking.show', $booking))->assertOk()
            ->assertSee('20 Des 2026')->assertSee('Minggu')
            ->assertSee('23 Des 2026')->assertSee('Rabu')
            ->assertDontSee('Sunday')->assertDontSee('Dec 2026');
    }

    public function test_guest_can_cancel_booking(): void
    {
        $booking = $this->booking();
        $this->open($booking);

        $this->post(route('booking.cancel', $booking))->assertSessionHas('success');

        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_guest_reviews_completed_booking_once(): void
    {
        $villa = $this->villa();
        $booking = $this->booking(['status' => 'completed']);
        $this->open($booking);

        $this->get(route('review.create', $booking))->assertOk();
        $this->post(route('review.store', $booking), ['rating' => 4, 'comment' => 'Nyaman'])->assertSessionHas('success');
        $this->post(route('review.store', $booking), ['rating' => 1])->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 1);
        $this->assertNull(Review::sole()->user_id);
        $this->assertSame(4.0, (float) $villa->fresh()->rating);

        $this->get(route('review.edit', $booking))->assertOk()->assertSee('Nyaman');
        $this->post(route('review.update', $booking), ['rating' => 5])->assertSessionHas('success');
        $this->assertSame(5.0, (float) Review::sole()->rating);

        $this->get(route('villa.detail', $villa))->assertOk()->assertSee('Sari Dewi');
    }

    public function test_unfinished_booking_cannot_be_reviewed(): void
    {
        $this->villa();
        $booking = $this->booking();
        $this->open($booking);

        $this->post(route('review.store', $booking), ['rating' => 5])->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_registration_and_account_pages_are_gone(): void
    {
        foreach (['/register', '/dashboard', '/profile', '/bookings'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_only_admin_can_log_in(): void
    {
        $customer = User::factory()->create();
        $admin = $this->admin();

        $this->post('/admin/login', ['email' => $customer->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_address_goes_straight_to_admin(): void
    {
        // Belum masuk: /admin menuju form login admin, bukan halaman tamu
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/bookings')->assertRedirect(route('login'));
        $this->get('/login')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()
            ->assertSee('Masuk Admin')
            ->assertDontSee('href="'.url('/').'"', false)
            ->assertDontSee('href="'.url('/contact').'"', false);

        $this->actingAs($this->admin());
        $this->get('/admin')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_is_emailed_once_when_admin_confirms(): void
    {
        Mail::fake();
        $booking = $this->booking();
        $this->actingAs($this->admin());
        $url = route('admin.booking.update-status', $booking);

        $this->post($url, ['status' => 'confirmed'])->assertSessionHas('success');
        $this->post($url, ['status' => 'confirmed']);

        Mail::assertSent(BookingConfirmed::class, 1);
        Mail::assertSent(BookingConfirmed::class, fn ($mail) => $mail->hasTo('tamu@example.com'));
    }

    public function test_other_statuses_send_no_email(): void
    {
        Mail::fake();
        $booking = $this->booking();
        $this->actingAs($this->admin());

        foreach (['cancelled', 'completed', 'pending'] as $status) {
            $this->post(route('admin.booking.update-status', $booking), ['status' => $status]);
        }

        Mail::assertNothingSent();
    }

    public function test_confirmation_email_content(): void
    {
        $booking = $this->booking(['status' => 'confirmed', 'check_in_date' => '2026-12-01']);
        $mail = new BookingConfirmed($booking);

        $mail->assertHasSubject("Pesanan Anda sudah diproses ({$booking->code})");
        $mail->assertSeeInHtml('Sari Dewi');
        $mail->assertSeeInHtml($booking->code);
        $mail->assertSeeInHtml('Villa Uji');
        $mail->assertSeeInHtml('01 Desember 2026');
        $mail->assertSeeInHtml('Rp 2.000.000');
        $mail->assertSeeInHtml(route('booking.lookup', ['kode' => $booking->code]));
    }

    public function test_status_is_saved_even_when_email_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('server email mati'));
        $booking = $this->booking();
        $this->actingAs($this->admin());

        $this->post(route('admin.booking.update-status', $booking), ['status' => 'confirmed'])
            ->assertSessionHas('error');

        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_guest_page_announces_confirmed_booking(): void
    {
        $booking = $this->booking();
        $this->open($booking);

        $this->get(route('booking.show', $booking))->assertDontSee('Pesanan Anda sudah diproses');

        $booking->update(['status' => 'confirmed']);

        $this->get(route('booking.show', $booking))->assertSee('Pesanan Anda sudah diproses');
    }

    public function test_admin_pages_show_guest_bookings(): void
    {
        $booking = $this->booking();
        $this->actingAs($this->admin());

        foreach ([
            route('admin.dashboard'),
            route('admin.bookings'),
            route('admin.booking.show', $booking),
        ] as $url) {
            $this->get($url)->assertOk()->assertSee('Sari Dewi');
        }

        $this->get(route('admin.reports'))->assertOk()->assertSee('Total tamu');
        $this->get(route('admin.users'))->assertOk();
    }

    public function test_admin_can_be_created_from_terminal(): void
    {
        $this->artisan('admin:create', ['email' => 'Baru@Example.com'])
            ->expectsQuestion('Nama admin', 'Admin Baru')
            ->expectsQuestion('Password (minimal 8 karakter)', 'rahasia-123')
            ->assertExitCode(0);

        $this->post('/admin/login', ['email' => 'baru@example.com', 'password' => 'rahasia-123'])
            ->assertRedirect(route('admin.dashboard'));
    }
}
