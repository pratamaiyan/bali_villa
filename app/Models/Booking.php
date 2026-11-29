<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * Huruf untuk kode pesanan, tanpa 0/O dan 1/I agar tidak salah ketik.
     */
    private const CODE_ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'villa_name',
        'villa_location',
        'price_per_night',
        'check_in_date',
        'check_out_date',
        'number_of_guests',
        'number_of_nights',
        'total_price',
        'status',
        'special_requests',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            $booking->code ??= static::generateCode();
        });
    }

    /**
     * Kode unik yang dipakai tamu (bersama email) untuk membuka pesanannya, mis. BV-7KQ2M9XD.
     */
    public static function generateCode(): string
    {
        do {
            $code = 'BV-';
            for ($i = 0; $i < 8; $i++) {
                $code .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
            }
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /**
     * Nama pemesan; booking lama tanpa nama memakai nama akunnya.
     */
    public function getGuestNameAttribute(): string
    {
        return $this->name ?? $this->user?->name ?? 'Tamu';
    }

    /**
     * Akun pemilik booking. Hanya ada pada booking lama; booking tamu tidak punya akun.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}