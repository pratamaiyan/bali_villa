<?php

namespace App\Http\Controllers;

use App\Models\Villa;
use Illuminate\Http\Request;

class VillaController extends Controller
{
    public function index(Request $request)
    {
        $query = Villa::where('is_active', true);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter location
        if ($request->filled('location')) {
            $query->where('location', $request->input('location'));
        }

        // Filter rating
        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', $request->input('min_rating'));
        }

        // Sort
        $sortBy = $request->input('sort_by', 'name');
        if ($sortBy === 'price_asc') {
            $query->orderBy('price_per_night', 'asc');
        } elseif ($sortBy === 'price_desc') {
            $query->orderBy('price_per_night', 'desc');
        } elseif ($sortBy === 'rating') {
            $query->orderBy('rating', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $villas = $query->paginate(6);
        $locations = Villa::where('is_active', true)->distinct()->pluck('location')->sort();

        return view('pages.villas', [
            'villas' => $villas,
            'locations' => $locations,
            'search' => $request->input('search', ''),
            'location' => $request->input('location', ''),
            'min_rating' => $request->input('min_rating', ''),
            'sort_by' => $request->input('sort_by', 'name'),
        ]);
    }
}