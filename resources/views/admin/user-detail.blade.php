@extends('layouts.app')

@section('title', 'User Detail - Admin')

@section('content')

<section class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <a href="{{ route('admin.users') }}" class="inline-flex items-center text-amber-500 hover:text-amber-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Users
        </a>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Detail User: {{ $user->name }}</h1>
            <p class="text-gray-600">Lihat informasi dan booking history user ini</p>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column - User Info -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- User Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Informasi Personal</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Nama:</span>
                            <span class="font-semibold text-gray-900">{{ $user->name }}</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Email:</span>
                            <span class="font-semibold text-gray-900">{{ $user->email }}</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Telepon:</span>
                            <span class="font-semibold text-gray-900">{{ $user->phone }}</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Email Verified:</span>
                            <span class="font-semibold">
                                @if($user->email_verified_at)
                                    <span class="text-green-600">✓ Verified</span>
                                @else
                                    <span class="text-red-600">✗ Not Verified</span>
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Terdaftar:</span>
                            <span class="font-semibold text-gray-900">{{ $user->created_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Booking History -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Riwayat Booking</h2>
                    
                    @if($user->bookings()->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->bookings()->orderBy('created_at', 'desc')->get() as $booking)
                                <div class="border rounded-lg p-4 hover:bg-gray-50 transition">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $booking->villa_name }}</p>
                                            <p class="text-sm text-gray-600">{{ $booking->villa_location }}</p>
                                        </div>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                            @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($booking->status === 'confirmed') bg-green-100 text-green-800
                                            @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800
                                            @endif
                                        ">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-sm mb-3">
                                        <div>
                                            <p class="text-gray-600">Check-in: <span class="font-semibold">{{ $booking->check_in_date->format('d M Y') }}</span></p>
                                            <p class="text-gray-600">Check-out: <span class="font-semibold">{{ $booking->check_out_date->format('d M Y') }}</span></p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-gray-600">{{ $booking->number_of_nights }} malam</p>
                                            <p class="font-bold text-amber-500">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.booking.show', $booking->id) }}" class="text-amber-500 hover:text-amber-600 text-sm font-semibold">
                                        Lihat Detail →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-600 text-center py-8">User ini belum memiliki booking apapun</p>
                    @endif
                </div>

            </div>

            <!-- Right Column - Summary -->
            <div class="lg:col-span-1">
                
                <!-- Stats Summary -->
                <div class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                    
                    <!-- Total Bookings -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm mb-2">Total Bookings</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $totalBookings }}</p>
                    </div>

                    <hr>

                    <!-- Total Spent -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm mb-2">Total Pengeluaran</p>
                        <p class="text-3xl font-bold text-amber-500">Rp {{ number_format($totalSpent / 1000000, 1) }}M</p>
                    </div>

                    <hr>

                    <!-- Average Booking -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm mb-2">Rata-rata Booking</p>
                        @if($totalBookings > 0)
                            <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalSpent / $totalBookings / 1000, 0, ',', '.') }}K</p>
                        @else
                            <p class="text-2xl font-bold text-gray-900">-</p>
                        @endif
                    </div>

                    <hr>

                    <!-- Member Since -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm mb-2">Member Sejak</p>
                        <p class="font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
                        <p class="text-xs text-gray-500 mt-1">({{ $user->created_at->diffInDays(now()) }} hari yang lalu)</p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection