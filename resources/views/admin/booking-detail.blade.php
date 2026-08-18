@extends('layouts.app')

@section('title', 'Booking Detail - Admin')

@section('content')

<section class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <a href="{{ route('admin.bookings') }}" class="inline-flex items-center text-amber-500 hover:text-amber-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Bookings
        </a>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Detail Pemesanan #{{ $booking->id }}</h1>
            <p class="text-gray-600">Kelola status dan informasi pemesanan ini</p>
        </div>

        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ $message }}
            </div>
        @endif

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column - Booking Info -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Customer Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Informasi Customer</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Nama:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->user->name }}</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Email:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Telepon:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->user->phone }}</span>
                        </div>
                    </div>
                </div>

                <!-- Villa Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Informasi Villa</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Nama Villa:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->villa_name }}</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Lokasi:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->villa_location }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga per Malam:</span>
                            <span class="font-semibold text-amber-500">Rp {{ number_format($booking->price_per_night, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Booking Details -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Tanggal & Tamu</h2>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Check-in</p>
                            <p class="text-xl font-bold text-gray-900">{{ $booking->check_in_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Check-out</p>
                            <p class="text-xl font-bold text-gray-900">{{ $booking->check_out_date->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between pb-3 border-t">
                            <span class="text-gray-600">Jumlah Malam:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->number_of_nights }} malam</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah Tamu:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->number_of_guests }} orang</span>
                        </div>
                    </div>
                </div>

                <!-- Special Requests -->
                @if($booking->special_requests)
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Permintaan Khusus</h2>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">{{ $booking->special_requests }}</p>
                    </div>
                @endif

            </div>

            <!-- Right Column - Status & Actions -->
            <div class="lg:col-span-1">
                
                <!-- Price Summary -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Ringkasan Harga</h2>
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ $booking->number_of_nights }} malam × Rp {{ number_format($booking->price_per_night, 0, ',', '.') }}</span>
                            <span class="font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="flex justify-between text-lg">
                            <span class="font-bold text-gray-900">Total:</span>
                            <span class="font-bold text-amber-500">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Status Management -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Update Status</h2>
                    
                    <!-- Current Status -->
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm mb-2">Status Saat Ini:</p>
                        <span class="px-4 py-2 rounded-full text-sm font-semibold 
                            @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status === 'confirmed') bg-green-100 text-green-800
                            @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif
                        ">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    <!-- Status Form -->
                    <form method="POST" action="{{ route('admin.booking.update-status', $booking->id) }}" class="space-y-3">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-semibold mb-2">Ubah Status:</label>
                            <select 
                                name="status"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                                required
                            >
                                <option value="">-- Pilih Status --</option>
                                <option value="pending" @if($booking->status === 'pending') selected @endif>Pending</option>
                                <option value="confirmed" @if($booking->status === 'confirmed') selected @endif>Confirmed</option>
                                <option value="completed" @if($booking->status === 'completed') selected @endif>Completed</option>
                                <option value="cancelled" @if($booking->status === 'cancelled') selected @endif>Cancelled</option>
                            </select>
                        </div>

                        <button 
                            type="submit" 
                            class="w-full bg-amber-500 text-white font-bold py-2 rounded-lg hover:bg-amber-600 transition"
                        >
                            Update Status
                        </button>
                    </form>
                </div>

                <!-- Booking Info -->
                <div class="bg-gray-50 p-4 rounded-lg mt-6 text-sm text-gray-600">
                    <p><strong>Dibuat:</strong> {{ $booking->created_at->format('d M Y H:i') }}</p>
                    <p><strong>Diupdate:</strong> {{ $booking->updated_at->format('d M Y H:i') }}</p>
                </div>

            </div>

        </div>

    </div>
</section>

@endsection