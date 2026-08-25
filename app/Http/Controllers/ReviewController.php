<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use App\Models\Villa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Show review form
     */
    public function create(Booking $booking)
    {
        // Check if user owns this booking
        if ($booking->user_id !== Auth::id()) {
            return redirect('/')->with('error', 'Akses ditolak');
        }

        // Check if booking is completed
        if ($booking->status !== 'completed') {
            return redirect('/bookings')->with('error', 'Hanya booking yang sudah selesai yang bisa di-review');
        }

        // Check if already reviewed
        if (Review::where('booking_id', $booking->id)->exists()) {
            return redirect('/booking/' . $booking->id)->with('error', 'Anda sudah memberikan review untuk booking ini');
        }

        // Get villa by name
        $villa = Villa::where('name', $booking->villa_name)->first();
        
        if (!$villa) {
            return redirect('/bookings')->with('error', 'Villa tidak ditemukan');
        }

        return view('review.create', [
            'booking' => $booking,
            'villa' => $villa,
        ]);
    }

    /**
     * Store review
     */
    public function store(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Rating harus dipilih',
            'rating.min' => 'Rating minimal 1 bintang',
            'rating.max' => 'Rating maksimal 5 bintang',
        ]);

        $villa = Villa::where('name', $booking->villa_name)->first();

        Review::create([
            'user_id' => Auth::id(),
            'villa_id' => $villa->id,
            'booking_id' => $booking->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect('/booking/' . $booking->id)->with('success', 'Review berhasil dikirim!');
    }
}