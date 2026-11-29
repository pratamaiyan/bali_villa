<?php

namespace App\Observers;

use App\Models\Review;
use App\Models\Villa;

class ReviewObserver
{
    /**
     * Handle the Review "created" event.
     */
    public function created(Review $review): void
    {
        $this->updateVillaRating($review->villa_id);
    }

    /**
     * Handle the Review "updated" event.
     */
    public function updated(Review $review): void
    {
        $this->updateVillaRating($review->villa_id);
    }

    /**
     * Handle the Review "deleted" event.
     */
    public function deleted(Review $review): void
    {
        $this->updateVillaRating($review->villa_id);
    }

    /**
     * Update villa rating based on reviews
     */
    private function updateVillaRating($villaId)
    {
        $villa = Villa::find($villaId);
        
        if (!$villa) {
            return;
        }

        $reviews = Review::where('villa_id', $villaId)->get();

        if ($reviews->count() > 0) {
            $averageRating = $reviews->avg('rating');
            $villa->update([
                'rating' => round($averageRating, 1),
                'review_count' => $reviews->count(),
            ]);
        }
    }
}