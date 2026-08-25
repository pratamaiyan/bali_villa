<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Villa extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'location',
        'description',
        'price_per_night',
        'bedrooms',
        'bathrooms',
        'capacity',
        'amenities',
        'rules',
        'cancellation_policy',
        'image_url',
        'rating',
        'review_count',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amenities' => 'json',
        'price_per_night' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    /**
     * Get the bookings for the villa.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

        /**
     * Get reviews for this villa
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}