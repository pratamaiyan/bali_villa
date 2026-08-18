<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Villa;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $totalRevenue = Booking::where('status', '!=', 'cancelled')->sum('total_price');

        $recentBookings = Booking::with('user')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'confirmedBookings' => $confirmedBookings,
            'totalRevenue' => $totalRevenue,
            'recentBookings' => $recentBookings,
        ]);
    }

    /**
     * Show all bookings
     */
    public function bookings()
    {
        $bookings = Booking::with('user')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.bookings', ['bookings' => $bookings]);
    }

    /**
     * Show booking details
     */
    public function bookingShow(Booking $booking)
    {
        $booking->load('user');
        return view('admin.booking-detail', ['booking' => $booking]);
    }

    /**
     * Update booking status
     */
    public function bookingUpdateStatus(Request $request, Booking $booking)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:pending,confirmed,cancelled,completed',
            ]);

            $booking->update(['status' => $validated['status']]);

            Log::info('Booking status updated', [
                'booking_id' => $booking->id,
                'status' => $validated['status'],
            ]);

            return back()->with('success', 'Status pemesanan berhasil diperbarui');

        } catch (\Exception $e) {
            Log::error('Update booking status error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show all users
     */
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users', ['users' => $users]);
    }

    /**
     * Show user details
     */
    public function userShow(User $user)
    {
        $user->load('bookings');
        $totalBookings = $user->bookings()->count();
        $totalSpent = $user->bookings()->sum('total_price');

        return view('admin.user-detail', [
            'user' => $user,
            'totalBookings' => $totalBookings,
            'totalSpent' => $totalSpent,
        ]);
    }

    /**
     * Show all villas (for management)
     */
   /**
     * Show all villas (for management)
     */
    public function villas()
    {
        $villas = Villa::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.villas', ['villas' => $villas]);
    }

    /**
     * Show create villa form
     */
    public function villaCreate()
    {
        return view('admin.villa-create');
    }

    /**
     * Store villa
     */
    public function villaStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'description' => 'required|string',
                'price_per_night' => 'required|numeric|min:0',
                'bedrooms' => 'required|integer|min:1',
                'bathrooms' => 'required|integer|min:1',
                'capacity' => 'required|integer|min:1',
                'amenities' => 'nullable|string',
                'rules' => 'nullable|string',
                'cancellation_policy' => 'nullable|string',
                'image_url' => 'nullable|url',
                'is_active' => 'nullable|boolean',
            ], [
                'name.required' => 'Nama villa harus diisi',
                'location.required' => 'Lokasi villa harus diisi',
                'description.required' => 'Deskripsi villa harus diisi',
                'price_per_night.required' => 'Harga per malam harus diisi',
                'bedrooms.required' => 'Jumlah kamar tidur harus diisi',
                'bathrooms.required' => 'Jumlah kamar mandi harus diisi',
                'capacity.required' => 'Kapasitas orang harus diisi',
            ]);

            Villa::create([
                'name' => $validated['name'],
                'location' => $validated['location'],
                'description' => $validated['description'],
                'price_per_night' => $validated['price_per_night'],
                'bedrooms' => $validated['bedrooms'],
                'bathrooms' => $validated['bathrooms'],
                'capacity' => $validated['capacity'],
                'amenities' => $validated['amenities'],
                'rules' => $validated['rules'],
                'cancellation_policy' => $validated['cancellation_policy'],
                'image_url' => $validated['image_url'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            Log::info('Villa created successfully', ['name' => $validated['name']]);

            return redirect()->route('admin.villas')->with('success', 'Villa berhasil ditambahkan');

        } catch (\Exception $e) {
            Log::error('Create villa error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show edit villa form
     */
    public function villaEdit(Villa $villa)
    {
        return view('admin.villa-edit', ['villa' => $villa]);
    }

    /**
     * Update villa
     */
    public function villaUpdate(Request $request, Villa $villa)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'description' => 'required|string',
                'price_per_night' => 'required|numeric|min:0',
                'bedrooms' => 'required|integer|min:1',
                'bathrooms' => 'required|integer|min:1',
                'capacity' => 'required|integer|min:1',
                'amenities' => 'nullable|string',
                'rules' => 'nullable|string',
                'cancellation_policy' => 'nullable|string',
                'image_url' => 'nullable|url',
                'is_active' => 'nullable|boolean',
            ]);

            $villa->update([
                'name' => $validated['name'],
                'location' => $validated['location'],
                'description' => $validated['description'],
                'price_per_night' => $validated['price_per_night'],
                'bedrooms' => $validated['bedrooms'],
                'bathrooms' => $validated['bathrooms'],
                'capacity' => $validated['capacity'],
                'amenities' => $validated['amenities'],
                'rules' => $validated['rules'],
                'cancellation_policy' => $validated['cancellation_policy'],
                'image_url' => $validated['image_url'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            Log::info('Villa updated successfully', ['villa_id' => $villa->id]);

            return redirect()->route('admin.villas')->with('success', 'Villa berhasil diperbarui');

        } catch (\Exception $e) {
            Log::error('Update villa error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete villa
     */
    public function villaDelete(Villa $villa)
    {
        try {
            $villaName = $villa->name;
            $villa->delete();

            Log::info('Villa deleted successfully', ['name' => $villaName]);

            return redirect()->route('admin.villas')->with('success', 'Villa berhasil dihapus');

        } catch (\Exception $e) {
            Log::error('Delete villa error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show admin reports
     */
    public function reports()
    {
        $totalRevenue = Booking::where('status', '!=', 'cancelled')->sum('total_price');
        $totalBookings = Booking::count();
        $totalUsers = User::count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        $bookingsByStatus = Booking::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        return view('admin.reports', [
            'totalRevenue' => $totalRevenue,
            'totalBookings' => $totalBookings,
            'totalUsers' => $totalUsers,
            'cancelledBookings' => $cancelledBookings,
            'bookingsByStatus' => $bookingsByStatus,
        ]);
    }
}