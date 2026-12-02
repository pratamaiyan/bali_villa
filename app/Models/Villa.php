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

    /** Situs foto yang bisa mengubah ukuran lewat parameter URL. */
    private const RESIZABLE_PHOTO_HOSTS = ['images.unsplash.com', 'images.pexels.com'];

    /**
     * URL foto villa selebar $width piksel. Admin boleh menempelkan URL apa saja, dan foto asli Pexels
     * bisa sebesar 8000px / 9 MB; foto sebesar itu membuat halaman tersendat saat dibuka karena browser
     * harus men-decode-nya. Unsplash dan Pexels mengecilkan foto lewat parameter URL, jadi untuk keduanya
     * diminta selebar yang dibutuhkan. URL dari situs lain dikembalikan apa adanya.
     */
    public function photoUrl(int $width): ?string
    {
        $url = trim((string) $this->image_url);
        if ($url === '') {
            return null;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        if (! in_array($host, self::RESIZABLE_PHOTO_HOSTS, true) || ! isset($parts['scheme'])) {
            return $url;
        }

        parse_str($parts['query'] ?? '', $query);
        // Tinggi dan lebar lama dibuang: hanya lebar baru yang dipakai, perbandingan sisi foto tetap
        unset($query['w'], $query['h'], $query['width'], $query['height'], $query['dpr']);
        $query = $host === 'images.pexels.com'
            ? array_merge($query, ['auto' => 'compress', 'cs' => 'tinysrgb', 'w' => $width])
            : array_merge($query, ['auto' => 'format', 'q' => 70, 'w' => $width]);

        return $parts['scheme'].'://'.$parts['host'].($parts['path'] ?? '').'?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * Isi atribut srcset untuk foto villa, atau null bila fotonya dari situs yang tidak bisa
     * mengubah ukuran (cukup src biasa).
     *
     * @param  list<int>  $widths
     */
    public function photoSrcset(array $widths): ?string
    {
        $host = strtolower((string) parse_url(trim((string) $this->image_url), PHP_URL_HOST));
        if (! in_array($host, self::RESIZABLE_PHOTO_HOSTS, true)) {
            return null;
        }

        return collect($widths)->map(fn (int $width) => $this->photoUrl($width)." {$width}w")->join(', ');
    }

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
     * Foto dan ciri khas kawasan yang dikenal, kunci = nama kawasan huruf kecil:
     * [ID foto Unsplash, teks alt, deskripsi singkat]. Kawasan lain tetap ditampilkan, tanpa foto.
     */
    public const AREA_INFO = [
        'ubud' => ['1555400038-63f5ba517a47', 'Sawah berundak Tegallalang di utara Ubud', 'Sawah berundak, hutan, dan pusat seni Bali. Udaranya lebih sejuk daripada di pesisir.'],
        'seminyak' => ['1554445525-07d0b1819efa', 'Matahari terbenam di Pantai Seminyak', 'Pantai untuk menikmati matahari terbenam, dengan restoran dan butik di sekitarnya.'],
        'kuta' => ['1491203856790-e013e361c22d', 'Peselancar membawa papan di Pantai Kuta', 'Ombak yang ramah untuk belajar selancar, dan dekat dengan bandara.'],
    ];

    /**
     * Kawasan dari villa aktif, urut dari yang villanya terbanyak lalu nama. Kawasan = lokasi tanpa
     * ", Bali" ("Ubud, Bali" -> "Ubud"); lokasi yang ditulis sedikit berbeda digabung.
     * Kunci = nama kawasan huruf kecil; isi: name, locations (penulisan aslinya), total, url.
     *
     * @return array<string, array{name: string, locations: list<string>, total: int, url: string}>
     */
    public static function areas(): array
    {
        $totals = static::where('is_active', true)->whereNotNull('location')->where('location', '!=', '')
            ->groupBy('location')->selectRaw('location, count(*) as total')->pluck('total', 'location');

        $areas = [];
        foreach ($totals as $location => $total) {
            $location = (string) $location;
            $name = preg_replace('/,\s*Bali$/i', '', trim($location)) ?: trim($location);
            $key = mb_strtolower($name);
            $areas[$key] ??= ['name' => $name, 'locations' => [], 'total' => 0];
            $areas[$key]['locations'][] = $location;
            $areas[$key]['total'] += (int) $total;
        }
        uasort($areas, fn ($a, $b) => [$b['total'], $a['name']] <=> [$a['total'], $b['name']]);

        foreach ($areas as &$area) {
            // Satu lokasi: tautan ke filter lokasinya. Beberapa penulisan (atau ada spasi di tepinya, yang
            // dibuang oleh filter di /villas): lewat pencarian nama kawasan.
            $single = count($area['locations']) === 1 && $area['locations'][0] === trim($area['locations'][0]);
            $area['url'] = $single
                ? route('villas.index', ['lokasi' => $area['locations'][0]])
                : route('villas.index', ['search' => $area['name']]);
        }

        return $areas;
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
