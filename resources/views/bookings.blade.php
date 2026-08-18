@extends('layouts.app')

@section('title', 'Booking Saya - Bali Villa')

@section('content')

<section class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Booking Saya</h1>
            <p class="text-gray-600">Kelola semua pemesanan villa Anda di sini</p>
        </div>

        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ $message }}
            </div>
        @endif

        <!-- Error Message -->
        @if ($message = Session::get('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                {{ $message }}
            </div>
        @endif

        <!-- Bookings Table -->
        @if ($bookings->count() > 0)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Villa</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Lokasi</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Check-in</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Check-out</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Total Harga</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $booking->villa_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->villa_location }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->check_in_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->check_out_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-amber-500">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                        @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($booking->status === 'confirmed') bg-green-100 text-green-800
                                        @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800
                                        @endif
                                    ">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('booking.show', $booking->id) }}" class="text-amber-500 hover:text-amber-600 font-semibold">
                                        Detail
                                    </a>
                                    @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                                        <form method="POST" action="{{ route('booking.cancel', $booking->id) }}" class="inline" onsubmit="return confirm('Yakin ingin membatalkan?')">
                                            @csrf
                                            <button type="submit" class="text-red-500 hover:text-red-600 font-semibold">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- Empty State -->
            <!-- Empty State -->
<div class="bg-white rounded-lg shadow-lg p-12 text-center">
    <div class="mb-4 flex justify-center">
        <img src="{{ asset('images/calendar-outline.png') }}" alt="Calendar" class="w-24 h-24">
    </div>
    <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Pemesanan</h3>
                <p class="text-gray-600 mb-6">Anda belum melakukan pemesanan villa apapun</p>
                <a href="{{ route('villas.index') }}" class="inline-block bg-amber-500 text-white px-8 py-3 rounded-lg hover:bg-amber-600 transition font-bold">
                    Lihat Villa
                </a>
            </div>
        @endif

    </div>
</section>

@endsection