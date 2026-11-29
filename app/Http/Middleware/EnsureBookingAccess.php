<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;

/**
 * Tamu tidak punya akun: sebuah pesanan hanya boleh dibuka oleh sesi yang
 * baru membuatnya, atau yang sudah memasukkan email + kode di "Cek Pesanan".
 */
class EnsureBookingAccess
{
    private const SESSION_KEY = 'booking_access';

    public static function grant(Request $request, Booking $booking): void
    {
        $ids = $request->session()->get(self::SESSION_KEY, []);

        $request->session()->put(self::SESSION_KEY, array_values(array_unique([...$ids, $booking->id])));
    }

    public function handle(Request $request, Closure $next)
    {
        $booking = $request->route('booking');

        if (! in_array($booking->id, $request->session()->get(self::SESSION_KEY, []), true)) {
            return redirect()->route('booking.lookup', ['kode' => $booking->code])
                ->with('error', 'Masukkan email dan kode pesanan untuk membuka pesanan ini.');
        }

        return $next($request);
    }
}
