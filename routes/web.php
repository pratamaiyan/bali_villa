<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VillaController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ContactController;

// Public Routes
Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1,contact')
    ->name('contact.store');

// Villa (terbuka untuk semua orang)
Route::get('/villas', [VillaController::class, 'index'])->name('villas.index');
Route::get('/villa/{villa}', [VillaController::class, 'show'])->name('villa.detail');

// Booking tamu: tanpa akun, cukup email
Route::post('/booking/store', [BookingController::class, 'store'])
    ->middleware('throttle:10,1,booking')
    ->name('booking.store');
Route::get('/cek-pesanan', [BookingController::class, 'lookupForm'])->name('booking.lookup');
Route::post('/cek-pesanan', [BookingController::class, 'lookup'])
    ->middleware('throttle:5,1,cek-pesanan')
    ->name('booking.lookup.submit');

// Satu pesanan: hanya bisa dibuka setelah membuatnya atau lewat "Cek Pesanan"
Route::middleware(\App\Http\Middleware\EnsureBookingAccess::class)->prefix('pesanan/{booking:code}')->group(function () {
    Route::get('/', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/batal', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Ulasan
    Route::get('/ulasan', [ReviewController::class, 'create'])->name('review.create');
    Route::post('/ulasan', [ReviewController::class, 'store'])->name('review.store');
    Route::get('/ulasan/edit', [ReviewController::class, 'edit'])->name('review.edit');
    Route::post('/ulasan/edit', [ReviewController::class, 'update'])->name('review.update');
});

// Login khusus admin (di luar grup admin agar bisa dibuka sebelum masuk)
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1,admin-login')
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::redirect('/login', '/admin/login'); // alamat lama

// Admin Routes (Protected - Hanya Admin)
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    // Alamat pendek: /admin langsung ke dashboard (atau ke form login bila belum masuk)
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Bookings Management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/booking/{booking}', [AdminController::class, 'bookingShow'])->name('booking.show');
    Route::post('/booking/{booking}/status', [AdminController::class, 'bookingUpdateStatus'])->name('booking.update-status');

    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/user/{user}', [AdminController::class, 'userShow'])->name('user.show');
        Route::delete('/user/{user}/delete', [AdminController::class, 'userDelete'])->name('user.delete');

    // Villas Management
    Route::get('/villas', [AdminController::class, 'villas'])->name('villas');
    Route::get('/villa/create', [AdminController::class, 'villaCreate'])->name('villa.create');
    Route::post('/villa/store', [AdminController::class, 'villaStore'])->name('villa.store');
    Route::get('/villa/{villa}/edit', [AdminController::class, 'villaEdit'])->name('villa.edit');
    Route::put('/villa/{villa}/update', [AdminController::class, 'villaUpdate'])->name('villa.update');
    Route::post('/villa/{villa}/delete', [AdminController::class, 'villaDelete'])->name('villa.delete');
    Route::post('/villa/{villa}/deactivate', [AdminController::class, 'villaDeactivate'])->name('villa.deactivate'); 

    // Pesan Kontak
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::get('/message/{message}', [AdminController::class, 'messageShow'])->name('message.show');
    Route::post('/messages/read-all', [AdminController::class, 'messageMarkAllRead'])->name('messages.read-all');
    Route::post('/message/{message}/read', [AdminController::class, 'messageMarkRead'])->name('message.read');
    Route::post('/message/{message}/unread', [AdminController::class, 'messageMarkUnread'])->name('message.unread');
    Route::delete('/message/{message}/delete', [AdminController::class, 'messageDelete'])->name('message.delete');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});