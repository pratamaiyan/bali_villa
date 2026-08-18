<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Store a newly created booking in database.
     */
    public function store(Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'villa_name' => 'required|string|max:255',
                'villa_location' => 'required|string|max:255',
                'price_per_night' => 'required|numeric|min:0',
                'check_in_date' => 'required|date|after_or_equal:today',
                'check_out_date' => 'required|date|after:check_in_date',
                'number_of_guests' => 'required|integer|min:1',
                'special_requests' => 'nullable|string|max:1000',
            ], [
                'villa_name.required' => 'Nama villa harus diisi',
                'villa_location.required' => 'Lokasi villa harus diisi',
                'price_per_night.required' => 'Harga per malam harus diisi',
                'check_in_date.required' => 'Tanggal check-in harus diisi',
                'check_in_date.after_or_equal' => 'Tanggal check-in tidak boleh di masa lalu',
                'check_out_date.required' => 'Tanggal check-out harus diisi',
                'check_out_date.after' => 'Tanggal check-out harus setelah check-in',
                'number_of_guests.required' => 'Jumlah tamu harus diisi',
            ]);

            // Calculate number of nights and total price
            $checkInDate = \Carbon\Carbon::parse($validated['check_in_date']);
            $checkOutDate = \Carbon\Carbon::parse($validated['check_out_date']);
            $numberOfNights = $checkOutDate->diffInDays($checkInDate);
            $totalPrice = $validated['price_per_night'] * $numberOfNights;

            // Create booking
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'villa_name' => $validated['villa_name'],
                'villa_location' => $validated['villa_location'],
                'price_per_night' => $validated['price_per_night'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'number_of_guests' => $validated['number_of_guests'],
                'number_of_nights' => $numberOfNights,
                'total_price' => $totalPrice,
                'special_requests' => $validated['special_requests'] ?? null,
                'status' => 'pending',
            ]);

            Log::info('Booking created successfully', [
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'villa_name' => $booking->villa_name,
            ]);

            return redirect()->route('bookings')->with('success', 'Pemesanan berhasil dibuat! Status: Pending');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Booking validation failed', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Booking error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display user's bookings.
     */
    public function index()
    {
        $bookings = Auth::user()->bookings()->orderBy('created_at', 'desc')->get();
        return view('bookings', ['bookings' => $bookings]);
    }

    /**
     * Cancel a booking.
     */
    public function cancel(Booking $booking)
    {
        try {
            // Check if user owns this booking
            if ($booking->user_id !== Auth::id()) {
                return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan pemesanan ini');
            }

            // Check if booking can be cancelled
            if ($booking->status !== 'pending' && $booking->status !== 'confirmed') {
                return back()->with('error', 'Pemesanan ini tidak dapat dibatalkan');
            }

            // Cancel booking
            $booking->update(['status' => 'cancelled']);

            Log::info('Booking cancelled', ['booking_id' => $booking->id]);

            return back()->with('success', 'Pemesanan berhasil dibatalkan');

        } catch (\Exception $e) {
            Log::error('Cancel booking error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show booking details.
     */
    public function show(Booking $booking)
    {
        // Check if user owns this booking
        if ($booking->user_id !== Auth::id()) {
            return redirect()->route('bookings')->with('error', 'Akses ditolak');
        }

        return view('booking-detail', ['booking' => $booking]);
    }
}