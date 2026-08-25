<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VillaController;
use App\Http\Controllers\ReviewController;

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

// Auth Routes - Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Auth Routes - Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

// Protected Routes - Harus Login (Customer)
Route::middleware('auth')->group(function () {
  // Villa Routes (Hanya bisa diakses setelah login)
Route::get('/villas', [VillaController::class, 'index'])->name('villas.index');
    Route::get('/villa-detail/{id}', function ($id) {
        return view('pages.villa-detail', ['id' => $id]);
    })->name('villa.detail');
    // Review Routes
Route::get('/booking/{booking}/review', [ReviewController::class, 'create'])->name('review.create');
Route::post('/booking/{booking}/review', [ReviewController::class, 'store'])->name('review.store');

    // Booking Routes
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');

    // User Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Routes (Protected - Hanya Admin)
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Bookings Management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/booking/{booking}', [AdminController::class, 'bookingShow'])->name('booking.show');
    Route::post('/booking/{booking}/status', [AdminController::class, 'bookingUpdateStatus'])->name('booking.update-status');

    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/user/{user}', [AdminController::class, 'userShow'])->name('user.show');

    // Villas Management
    Route::get('/villas', [AdminController::class, 'villas'])->name('villas');
    Route::get('/villa/create', [AdminController::class, 'villaCreate'])->name('villa.create');
    Route::post('/villa/store', [AdminController::class, 'villaStore'])->name('villa.store');
    Route::get('/villa/{villa}/edit', [AdminController::class, 'villaEdit'])->name('villa.edit');
    Route::post('/villa/{villa}/update', [AdminController::class, 'villaUpdate'])->name('villa.update');
    Route::post('/villa/{villa}/delete', [AdminController::class, 'villaDelete'])->name('villa.delete');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});