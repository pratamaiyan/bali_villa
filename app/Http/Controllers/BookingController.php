<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureBookingAccess;
use App\Models\Booking;
use App\Models\Villa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    /**
     * Simpan booking dari tamu (tanpa akun, cukup nama dan email).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'villa_id' => ['required', Rule::exists('villas', 'id')->where('is_active', true)],
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'check_in_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'check_out_date' => 'required|date_format:Y-m-d|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string|max:1000',
        ], [
            'villa_id.required' => 'Villa harus dipilih',
            'villa_id.exists' => 'Villa ini sedang tidak tersedia',
            'name.required' => 'Nama lengkap harus diisi',
            'name.max' => 'Nama maksimal 100 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.max' => 'Email maksimal 150 karakter',
            'check_in_date.required' => 'Tanggal check-in harus diisi',
            'check_in_date.date_format' => 'Tanggal check-in tidak valid',
            'check_in_date.after_or_equal' => 'Tanggal check-in tidak boleh di masa lalu',
            'check_out_date.required' => 'Tanggal check-out harus diisi',
            'check_out_date.date_format' => 'Tanggal check-out tidak valid',
            'check_out_date.after' => 'Tanggal check-out harus setelah check-in',
            'number_of_guests.required' => 'Jumlah tamu harus diisi',
            'number_of_guests.min' => 'Jumlah tamu minimal 1',
            'special_requests.max' => 'Permintaan khusus maksimal 1000 karakter',
        ]);

        // Nama, lokasi, dan harga selalu diambil dari database, bukan dari form
        $villa = Villa::findOrFail($validated['villa_id']);

        $request->validate(
            ['number_of_guests' => 'integer|max:'.$villa->capacity],
            ['number_of_guests.max' => "Villa ini maksimal untuk {$villa->capacity} tamu"],
        );

        $numberOfNights = (int) Carbon::parse($validated['check_in_date'])
            ->diffInDays(Carbon::parse($validated['check_out_date']));

        $booking = Booking::create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'villa_name' => $villa->name,
            'villa_location' => $villa->location,
            'price_per_night' => $villa->price_per_night,
            'check_in_date' => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'number_of_guests' => $validated['number_of_guests'],
            'number_of_nights' => $numberOfNights,
            'total_price' => $villa->price_per_night * $numberOfNights,
            'special_requests' => $validated['special_requests'] ?? null,
            'status' => 'pending',
        ]);

        Log::info('Booking created successfully', [
            'booking_id' => $booking->id,
            'villa_name' => $booking->villa_name,
        ]);

        EnsureBookingAccess::grant($request, $booking);

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Pemesanan berhasil dibuat! Simpan kode pesanan Anda.');
    }

    /**
     * Form "Cek Pesanan".
     */
    public function lookupForm(Request $request)
    {
        return view('booking-lookup', ['code' => $request->string('kode')->toString()]);
    }

    /**
     * Buka pesanan dengan kombinasi email + kode.
     */
    public function lookup(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|max:20',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'code.required' => 'Kode pesanan harus diisi',
            'code.max' => 'Kode pesanan terlalu panjang',
        ]);

        // Terima juga kode yang diketik huruf kecil, berspasi, atau tanpa awalan "BV-"
        $code = Str::upper(preg_replace('/\s+/', '', $validated['code']));
        $code = 'BV-'.preg_replace('/^BV-?(?=.{8}$)/', '', $code);

        $booking = Booking::where('code', $code)
            ->where('email', Str::lower($validated['email']))
            ->first();

        if (! $booking) {
            return back()
                ->withErrors(['code' => 'Email atau kode pesanan tidak cocok.'])
                ->withInput();
        }

        EnsureBookingAccess::grant($request, $booking);

        return redirect()->route('booking.show', $booking);
    }

    /**
     * Detail pesanan.
     */
    public function show(Booking $booking)
    {
        return view('booking-detail', [
            'booking' => $booking,
            'review' => $booking->review,
        ]);
    }

    /**
     * Batalkan pesanan.
     */
    public function cancel(Booking $booking)
    {
        if (! in_array($booking->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Pemesanan ini tidak dapat dibatalkan');
        }

        $booking->update(['status' => 'cancelled']);

        Log::info('Booking cancelled', ['booking_id' => $booking->id]);

        return back()->with('success', 'Pemesanan berhasil dibatalkan');
    }
}
