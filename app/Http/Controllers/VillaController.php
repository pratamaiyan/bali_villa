<?php

namespace App\Http\Controllers;

use App\Models\Villa;
use Illuminate\Http\Request;

class VillaController extends Controller
{
    /**
     * Show villas with search & filter
     */
    public function index(Request $request)
    {
        $query = Villa::where('is_active', true);

        // Search by name or location
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', $request->input('location'));
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price_per_night', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_night', '<=', $request->input('max_price'));
        }

        // Filter by rating
        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', $request->input('min_rating'));
        }

        // Filter by capacity
        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->input('capacity'));
        }

        // Sort results
        $sortBy = $request->input('sort_by', 'name');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price_per_night', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price_per_night', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $villas = $query->paginate(12);

        // Get unique locations for filter dropdown
        $locations = Villa::where('is_active', true)
            ->distinct()
            ->pluck('location')
            ->sort();

        return view('pages.villas', [
            'villas' => $villas,
            'locations' => $locations,
            'search' => $request->input('search'),
            'location' => $request->input('location'),
            'min_price' => $request->input('min_price'),
            'max_price' => $request->input('max_price'),
            'min_rating' => $request->input('min_rating'),
            'capacity' => $request->input('capacity'),
            'sort_by' => $request->input('sort_by', 'name'),
        ]);
    }
}