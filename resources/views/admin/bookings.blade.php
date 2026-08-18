@extends('layouts.app')

@section('title', 'Manage Bookings - Admin')

@section('content')

<section class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Kelola Bookings</h1>
                <p class="text-gray-600">Total: {{ $bookings->total() }} bookings</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ $message }}
            </div>
        @endif

        <!-- Bookings Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Customer</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Villa</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Check-in</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Check-out</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Total</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-bold text-gray-900">#{{ $booking->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $booking->user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $booking->villa_name }}</td>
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
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.booking.show', $booking->id) }}" class="text-amber-500 hover:text-amber-600 font-semibold">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-600">
                                Belum ada bookings
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $bookings->links() }}
        </div>

    </div>
</section>

@endsection