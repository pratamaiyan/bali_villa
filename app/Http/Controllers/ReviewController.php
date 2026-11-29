<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Villa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Satu booking punya paling banyak satu ulasan. Akses ke booking
 * sudah dijaga oleh middleware EnsureBookingAccess.
 */
class ReviewController extends Controller
{
    /**
     * Show review form
     */
    public function create(Booking $booking)
    {
        if ($error = $this->cannotReview($booking)) {
            return redirect()->route('booking.show', $booking)->with('error', $error);
        }

        return view('review.create', [
            'booking' => $booking,
            'villa' => Villa::where('name', $booking->villa_name)->first(),
        ]);
    }

    /**
     * Store review
     */
    public function store(Request $request, Booking $booking)
    {
        $validated = $this->validateReview($request);

        // Baris booking dikunci agar klik ganda tidak menghasilkan dua ulasan
        $error = DB::transaction(function () use ($booking, $validated) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($error = $this->cannotReview($locked)) {
                return $error;
            }

            $locked->review()->create([
                'user_id' => $locked->user_id,
                'villa_id' => Villa::where('name', $locked->villa_name)->value('id'),
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]);

            return null;
        });

        if ($error) {
            return redirect()->route('booking.show', $booking)->with('error', $error);
        }

        return redirect()->route('booking.show', $booking)
            ->with('success', '✓ Review berhasil ditambahkan! Terima kasih atas feedback Anda.');
    }

    /**
     * Show edit review form
     */
    public function edit(Booking $booking)
    {
        $review = $booking->review()->firstOrFail();

        return view('review.edit', [
            'review' => $review,
            'booking' => $booking,
            'villa' => $review->villa,
        ]);
    }

    /**
     * Update review
     */
    public function update(Request $request, Booking $booking)
    {
        $booking->review()->firstOrFail()->update($this->validateReview($request));

        return redirect()->route('booking.show', $booking)->with('success', '✓ Review berhasil diupdate!');
    }

    private function cannotReview(Booking $booking): ?string
    {
        if ($booking->status !== 'completed') {
            return 'Hanya booking yang sudah selesai yang bisa di-review';
        }

        if ($booking->review()->exists()) {
            return 'Anda sudah memberikan review untuk booking ini';
        }

        if (! Villa::where('name', $booking->villa_name)->exists()) {
            return 'Villa tidak ditemukan';
        }

        return null;
    }

    private function validateReview(Request $request): array
    {
        return $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Rating harus dipilih',
            'rating.min' => 'Rating minimal 1 bintang',
            'rating.max' => 'Rating maksimal 5 bintang',
            'comment.max' => 'Komentar maksimal 500 karakter',
        ]);
    }
}
