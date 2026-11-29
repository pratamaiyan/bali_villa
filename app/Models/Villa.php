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
     * Fasilitas sebagai daftar teks. Kolom amenities bisa berisi array JSON, string JSON
     * ("WiFi, AC, Kolam Renang" dari form admin), atau teks biasa dari sebelum cast json dipakai.
     *
     * @return list<string>
     */
    public function amenityList(): array
    {
        // Teks biasa yang bukan JSON terbaca null oleh cast; pakai nilai mentahnya
        $value = $this->amenities ?? $this->getRawOriginal('amenities');

        // Nilai yang ter-encode lebih dari sekali ("\"WiFi, AC\"") dibuka sampai bukan JSON lagi
        for ($i = 0; $i < 3 && is_string($value); $i++) {
            $decoded = json_decode($value, true);
            if (! is_array($decoded) && ! is_string($decoded)) {
                break;
            }
            $value = $decoded;
        }

        if (is_string($value)) {
            $value = preg_split('/[\r\n,]+/', $value);
        }

        if (! is_array($value)) {
            return [];
        }

        $items = array_map(fn ($item) => is_scalar($item) ? trim((string) $item) : '', $value);

        return array_values(array_filter($items, fn ($item) => $item !== ''));
    }

    /**
     * Nama ikon (public/image/{nama}.png) untuk sebuah fasilitas, atau null bila tidak ada yang cocok.
     */
    public static function amenityIcon(string $amenity): ?string
    {
        $map = [
            'wifi' => '/wi-?fi|internet/i',
            'air-conditioner' => '/\bac\b|air\s*con|pendingin/i',
            'swimming-pool' => '/kolam|pool|swim|renang/i',
            'kitchen-table' => '/dapur|kitchen/i',
            'restaurant' => '/restor|restaurant|sarapan|breakfast|makan|chef|bbq|dining/i',
            'yoga' => '/yoga|spa\b|massage|pijat|meditasi/i',
            'bath' => '/bath|mandi|jacuzzi|tub|shower/i',
            'bedroom' => '/bedroom|kamar|bed\b|kasur/i',
            'service' => '/service|layanan|cleaning|laundry|butler|concierge|pelayan|staf|staff/i',
            'computer' => '/\btv\b|televisi|komputer|workspace|kerja/i',
        ];

        foreach ($map as $icon => $pattern) {
            if (preg_match($pattern, $amenity)) {
                return $icon;
            }
        }

        return null;
    }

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
