<?php

namespace App\Http\Controllers;

use App\Models\Villa;
use Illuminate\Http\Request;

class VillaController extends Controller
{
    /**
     * Rentang harga per malam: [batas bawah (termasuk), batas atas (tidak termasuk)].
     * Batas atas tidak termasuk agar villa Rp 500.000 tidak masuk "di bawah Rp 500 rb".
     */
    private const PRICE_RANGES = [
        '0-500' => [null, 500000],
        '500-1000' => [500000, 1000000],
        '1000-2000' => [1000000, 2000000],
        '2000+' => [2000000, null],
    ];

    private const MIN_RATINGS = ['4', '3', '2'];

    private const SORTS = ['price_asc', 'price_desc', 'rating'];

    public function index(Request $request)
    {
        // Hanya nilai teks yang dikenali; ?search[]=x atau ?harga=asal diabaikan, bukan membuat error
        $text = fn (string $key) => is_string($value = $request->input($key)) ? trim($value) : '';
        $filters = [
            'search' => $text('search'),
            'lokasi' => $text('lokasi'),
            'harga' => array_key_exists($text('harga'), self::PRICE_RANGES) ? $text('harga') : '',
            'rating' => in_array($text('rating'), self::MIN_RATINGS, true) ? $text('rating') : '',
            'urutkan' => in_array($text('urutkan'), self::SORTS, true) ? $text('urutkan') : '',
        ];

        // Pencarian, harga, dan rating. Lokasi diterapkan belakangan agar jumlah villa per lokasi
        // (angka di tab lokasi) mengikuti filter lain.
        $base = Villa::where('is_active', true)
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $like = '%'.$filters['search'].'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('description', 'like', $like));
            })
            ->when($filters['harga'] !== '', function ($query) use ($filters) {
                [$min, $max] = self::PRICE_RANGES[$filters['harga']];
                $query->when($min !== null, fn ($q) => $q->where('price_per_night', '>=', $min))
                    ->when($max !== null, fn ($q) => $q->where('price_per_night', '<', $max));
            })
            ->when($filters['rating'] !== '', fn ($query) => $query->where('rating', '>=', (int) $filters['rating']));

        $locations = Villa::where('is_active', true)->whereNotNull('location')->where('location', '!=', '')
            ->distinct()->orderBy('location')->pluck('location');
        $counts = (clone $base)->groupBy('location')->selectRaw('location, count(*) as total')->pluck('total', 'location');
        $locationCounts = $locations->mapWithKeys(fn ($location) => [$location => (int) ($counts[$location] ?? 0)]);

        $query = (clone $base)->when($filters['lokasi'] !== '', fn ($q) => $q->where('location', $filters['lokasi']));
        match ($filters['urutkan']) {
            'price_asc' => $query->orderBy('price_per_night'),
            'price_desc' => $query->orderByDesc('price_per_night'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('review_count'),
            default => $query->orderByDesc('created_at'),
        };

        // id sebagai pemutus seri agar urutan stabil antarhalaman; filter ikut di tautan halaman
        $villas = $query->orderByDesc('id')
            ->paginate(6)
            ->appends(array_filter($filters, fn ($value) => $value !== ''));

        // Halaman di luar jangkauan (mis. setelah filter mengecil): ke halaman terakhir
        if ($villas->isEmpty() && $villas->currentPage() > 1 && $villas->total() > 0) {
            return redirect($villas->url($villas->lastPage()));
        }

        return view('pages.villas', [
            'villas' => $villas,
            'filters' => $filters,
            'locations' => $locations,
            'locationCounts' => $locationCounts,
            'totalActive' => Villa::where('is_active', true)->count(),
        ]);
    }

    /**
     * Show villa detail
     */
    public function show(Villa $villa)
    {
        // Villa nonaktif hanya bisa dipratinjau admin
        abort_if(! $villa->is_active && auth()->user()?->role !== 'admin', 404);

        $reviews = $villa->reviews()->with(['user', 'booking'])->latest()->get();

        $related = Villa::where('is_active', true)
            ->where('id', '!=', $villa->id)
            ->orderByRaw('location = ? desc', [$villa->location])
            ->orderByDesc('rating')
            ->limit(3)
            ->get();

        return view('pages.villa-detail', [
            'villa' => $villa,
            'reviews' => $reviews,
            'related' => $related,
        ]);
    }
}
