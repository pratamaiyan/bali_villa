<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Mail\BookingConfirmed;
use Illuminate\Support\Facades\Mail;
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
        $totalGuests = Booking::distinct()->count('email');
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $totalRevenue = abs(Booking::where('status', '!=', 'cancelled')->sum('total_price'));

        $recentBookings = Booking::with('user')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', [
            'totalGuests' => $totalGuests,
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

            // Email hanya dikirim saat status berubah menjadi disetujui, bukan saat disimpan ulang
            $justConfirmed = $validated['status'] === 'confirmed' && $booking->status !== 'confirmed';

            $booking->update(['status' => $validated['status']]);

            Log::info('Booking status updated', [
                'booking_id' => $booking->id,
                'status' => $validated['status'],
            ]);

            if ($justConfirmed) {
                return $this->sendConfirmationEmail($booking);
            }

            return back()->with('success', '✓ Status pemesanan berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Update booking status error', ['error' => $e->getMessage()]);
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Beri tahu tamu bahwa pesanannya disetujui. Kegagalan email tidak membatalkan perubahan status.
     */
    private function sendConfirmationEmail(Booking $booking)
    {
        $saved = '✓ Status pemesanan berhasil diperbarui!';

        if (! $booking->email) {
            return back()->with('success', $saved . ' Booking ini tidak memiliki email.');
        }

        try {
            Mail::to($booking->email)->send(new BookingConfirmed($booking));
        } catch (\Throwable $e) {
            Log::error('Booking confirmation email failed', ['booking_id' => $booking->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Status diperbarui, tetapi email ke tamu gagal dikirim. Periksa pengaturan email.');
        }

        if (config('mail.default') === 'log') {
            return back()->with('success', $saved . ' Email belum terkirim: pengaturan email masih mode log.');
        }

        return back()->with('success', $saved . ' Email pemberitahuan dikirim ke ' . $booking->email . '.');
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
        // Di luar try, agar kesalahan isian tampil di kolomnya masing-masing
        $validated = $this->validateVilla($request);

        try {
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

            return redirect()->route('admin.villas')->with('success', '✓ Villa berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('Create villa error', ['error' => $e->getMessage()]);
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage())->withInput();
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
        $validated = $this->validateVilla($request);

        try {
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

            return redirect()->route('admin.villas')->with('success', '✓ Villa berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Update villa error', ['error' => $e->getMessage()]);
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Aturan isian form villa, dipakai saat menambah maupun mengubah.
     */
    private function validateVilla(Request $request): array
    {
        return $request->validate([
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
            'name.string' => 'Nama villa harus berupa teks',
            'name.max' => 'Nama villa maksimal 255 karakter',
            'location.required' => 'Lokasi villa harus diisi',
            'location.string' => 'Lokasi villa harus berupa teks',
            'location.max' => 'Lokasi villa maksimal 255 karakter',
            'description.required' => 'Deskripsi villa harus diisi',
            'description.string' => 'Deskripsi villa harus berupa teks',
            'price_per_night.required' => 'Harga per malam harus diisi',
            'price_per_night.numeric' => 'Harga per malam harus berupa angka',
            'price_per_night.min' => 'Harga per malam tidak boleh negatif',
            'bedrooms.required' => 'Jumlah kamar tidur harus diisi',
            'bedrooms.integer' => 'Jumlah kamar tidur harus berupa angka bulat',
            'bedrooms.min' => 'Jumlah kamar tidur minimal 1',
            'bathrooms.required' => 'Jumlah kamar mandi harus diisi',
            'bathrooms.integer' => 'Jumlah kamar mandi harus berupa angka bulat',
            'bathrooms.min' => 'Jumlah kamar mandi minimal 1',
            'capacity.required' => 'Kapasitas tamu harus diisi',
            'capacity.integer' => 'Kapasitas tamu harus berupa angka bulat',
            'capacity.min' => 'Kapasitas tamu minimal 1',
            'amenities.string' => 'Fasilitas harus berupa teks',
            'rules.string' => 'Peraturan villa harus berupa teks',
            'cancellation_policy.string' => 'Kebijakan pembatalan tidak valid',
            'image_url.url' => 'URL gambar tidak valid',
            'is_active.boolean' => 'Status villa tidak valid',
        ]);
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

            return redirect()->route('admin.villas')->with('success', '✓ Villa berhasil dihapus!');

        } catch (\Exception $e) {
            Log::error('Delete villa error', ['error' => $e->getMessage()]);
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show admin reports
     */
    public function reports()
    {
        $totalRevenue = Booking::where('status', '!=', 'cancelled')->sum('total_price');
        $totalBookings = Booking::count();
        $totalGuests = Booking::distinct()->count('email');
        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        $bookingsByStatus = Booking::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        return view('admin.reports', [
            'totalRevenue' => $totalRevenue,
            'totalBookings' => $totalBookings,
            'totalGuests' => $totalGuests,
            'cancelledBookings' => $cancelledBookings,
            'bookingsByStatus' => $bookingsByStatus,
        ]);
    }

    /**
     * Delete user
     */
    public function userDelete(User $user)
    {
        try {
            $userName = $user->name;
            $user->delete();

            Log::info('User deleted successfully', ['name' => $userName]);

            return redirect()->route('admin.users')->with('success', '✓ User berhasil dihapus!');

        } catch (\Exception $e) {
            Log::error('Delete user error', ['error' => $e->getMessage()]);
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function villaDeactivate(Villa $villa)
{
    try {
        $villa->update([
            'is_active' => false
        ]);

        return redirect()->route('admin.villa.edit', $villa->id)
            ->with('success', 'Villa berhasil dinonaktifkan');
    } catch (\Exception $e) {
        return redirect()->route('admin.villa.edit', $villa->id)
            ->with('error', 'Gagal menonaktifkan villa: ' . $e->getMessage());
    }
}

    /**
     * Daftar pesan dari form kontak
     */
    public function messages(Request $request)
    {
        $filter = $request->input('filter') === 'unread' ? 'unread' : 'all';

        $query = ContactMessage::with('reader')->latest();
        if ($filter === 'unread') {
            $query->where('is_read', false);
        }

        return view('admin.messages', [
            'messages' => $query->paginate(15)->withQueryString(),
            'filter' => $filter,
            'totalMessages' => ContactMessage::count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
        ]);
    }

    /**
     * Detail pesan (otomatis ditandai sudah dibaca)
     */
    public function messageShow(ContactMessage $message)
    {
        $message->markAsRead(auth()->id());

        return view('admin.message-detail', ['message' => $message->load(['user', 'reader'])]);
    }

    /**
     * Tandai pesan sebagai belum dibaca
     */
    public function messageMarkUnread(ContactMessage $message)
    {
        $message->markAsUnread();

        return redirect()->route('admin.messages')->with('success', 'Pesan ditandai belum dibaca.');
    }

    /**
     * Tandai pesan sebagai sudah dibaca tanpa membukanya
     */
    public function messageMarkRead(ContactMessage $message)
    {
        $message->markAsRead(auth()->id());

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    /**
     * Tandai semua pesan sebagai sudah dibaca
     */
    public function messageMarkAllRead()
    {
        $count = ContactMessage::where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now(), 'read_by' => auth()->id()]);

        return redirect()->route('admin.messages')
            ->with('success', $count > 0 ? "{$count} pesan ditandai sudah dibaca." : 'Tidak ada pesan baru.');
    }

    /**
     * Hapus pesan
     */
    public function messageDelete(ContactMessage $message)
    {
        $message->delete();

        return redirect()->route('admin.messages')->with('success', 'Pesan berhasil dihapus.');
    }
}   