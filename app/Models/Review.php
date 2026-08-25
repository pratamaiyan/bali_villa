<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'villa_id',
        'booking_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
    ];

    /**
     * Get the user that wrote the review
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the villa being reviewed
     */
    public function villa()
    {
        return $this->belongsTo(Villa::class);
    }

    /**
     * Get the booking associated with review
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}