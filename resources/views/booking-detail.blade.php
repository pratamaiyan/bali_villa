@extends('layouts.app')

@section('title', 'Detail Booking - Bali Villa')

@section('content')

<section class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <a href="{{ route('bookings') }}" class="inline-flex items-center text-amber-500 hover:text-amber-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Booking Saya
        </a>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Detail Pemesanan</h1>
            <p class="text-gray-600">Booking ID: #{{ $booking->id }}</p>
        </div>

        <!-- Status Badge -->
        <div class="mb-6">
            <span class="px-4 py-2 rounded-full text-sm font-semibold 
                @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($booking->status === 'confirmed') bg-green-100 text-green-800
                @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                @else bg-gray-100 text-gray-800
                @endif
            ">
                Status: {{ ucfirst($booking->status) }}
            </span>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column - Booking Info -->
            <div class="lg:col-span-2 space-y-6">
                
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

                <!-- Check-in & Check-out -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Tanggal Pemesanan</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600 text-sm mb-2">Check-in</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $booking->check_in_date->format('d M Y') }}</p>
                            <p class="text-gray-600 text-sm">{{ $booking->check_in_date->format('l') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-2">Check-out</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $booking->check_out_date->format('d M Y') }}</p>
                            <p class="text-gray-600 text-sm">{{ $booking->check_out_date->format('l') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Guest Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Informasi Tamu</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Jumlah Tamu:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->number_of_guests }} orang</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Jumlah Malam:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->number_of_nights }} malam</span>
                        </div>
                        @if($booking->special_requests)
                            <div class="pt-3">
                                <p class="text-gray-600 mb-2">Permintaan Khusus:</p>
                                <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">{{ $booking->special_requests }}</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Right Column - Price Summary -->
            <div class="lg:col-span-1">
                
                <!-- Price Breakdown -->
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-24">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Ringkasan Harga</h2>
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ $booking->number_of_nights }} malam × Rp {{ number_format($booking->price_per_night, 0, ',', '.') }}</span>
                            <span class="font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pajak & Biaya</span>
                            <span class="font-semibold">Rp 0</span>
                        </div>
                        <hr class="my-2">
                        <div class="flex justify-between text-lg">
                            <span class="font-bold text-gray-900">Total:</span>
                            <span class="font-bold text-amber-500 text-xl">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="space-y-3">
                        @if($booking->status === 'completed')
                            <a href="{{ route('review.create', $booking->id) }}" class="block text-center bg-amber-500 text-white font-bold py-2 rounded-lg hover:bg-amber-600 transition">
                                Beri Review
                            </a>
                        @elseif($booking->status !== 'cancelled')
                            <form method="POST" action="{{ route('booking.cancel', $booking->id) }}" onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?')">
                                @csrf
                                <button type="submit" class="w-full bg-red-500 text-white font-bold py-2 rounded-lg hover:bg-red-600 transition">
                                    Batalkan Pemesanan
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('bookings') }}" class="block text-center bg-gray-200 text-gray-900 font-bold py-2 rounded-lg hover:bg-gray-300 transition">
                            Kembali
                        </a>
                    </div>


                                        <!-- Reviews Section -->
                    @php
                        $review = App\Models\Review::where('booking_id', $booking->id)->first();
                    @endphp

                    @if($review)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Review Anda</h3>
                                                        <div class="flex items-center mb-3 space-x-1">
                                <span class="text-2xl font-bold text-gray-900">{{ $review->rating }}</span>
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <img src="{{ asset('image/star.png') }}" alt="Star" class="w-6 h-6">
                                    @else
                                        <img src="{{ asset('image/star.png') }}" alt="Star" class="w-6 h-6 opacity-30">
                                    @endif
                                @endfor
                            </div>
                            <p class="text-gray-700 mb-3">{{ $review->comment ?? 'Tidak ada komentar' }}</p>
                            <p class="text-xs text-gray-500">Dikirim: {{ $review->created_at->format('d M Y H:i') }}</p>
                        </div>
                    @endif

                    <!-- Info -->
                    <p class="text-xs text-gray-500 text-center mt-4">
                        Booking dibuat: {{ $booking->created_at->format('d M Y H:i') }}
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>

@endsection