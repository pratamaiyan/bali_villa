@extends('layouts.app')

@section('title', 'Admin Dashboard - Bali Villa')

@section('content')

<section class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
            <p class="text-gray-600">Kelola semua data Bali Villa dari sini</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Total Users -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Users</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $totalUsers }}</p>
                    </div>
                    <img src="{{ asset('image/group.png') }}" alt="Users" class="w-16 h-16 opacity-30">
                </div>
            </div>

            <!-- Total Bookings -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Bookings</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $totalBookings }}</p>
                    </div>
                    <img src="{{ asset('image/calendar-outline.png') }}" alt="Bookings" class="w-16 h-16 opacity-30">
                </div>
            </div>

            <!-- Pending Bookings -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Pending Bookings</p>
                        <p class="text-4xl font-bold text-yellow-600">{{ $pendingBookings }}</p>
                    </div>
                    <img src="{{ asset('image/calendar-outline.png') }}" alt="Pending" class="w-16 h-16 opacity-30">
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Revenue</p>
                        <p class="text-2xl font-bold text-amber-600">Rp {{ number_format($totalRevenue / 1000000, 1) }}M</p>
                    </div>
                    <img src="{{ asset('image/wallet.png') }}" alt="Revenue" class="w-16 h-16 opacity-30">
                </div>
            </div>

        </div> <!-- Penutup Tag untuk Stats Grid -->

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('admin.bookings') }}" class="bg-amber-500 text-white p-4 rounded-lg hover:bg-amber-600 transition text-center font-semibold">
                Kelola Booking
            </a>
            <a href="{{ route('admin.users') }}" class="bg-blue-500 text-white p-4 rounded-lg hover:bg-blue-600 transition text-center font-semibold">
                Kelola Users
            </a>
            <a href="{{ route('admin.villas') }}" class="bg-green-500 text-white p-4 rounded-lg hover:bg-green-600 transition text-center font-semibold">
                Kelola Villas
            </a>
            <a href="{{ route('admin.reports') }}" class="bg-purple-500 text-white p-4 rounded-lg hover:bg-purple-600 transition text-center font-semibold">
                Lihat Reports
            </a>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">Recent Bookings</h2>
            </div>
            
            @if ($recentBookings->count() > 0)
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Villa</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Customer</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Check-in</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Total</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentBookings as $booking)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $booking->villa_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $booking->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->check_in_date->format('d M Y') }}</td>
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
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-6 text-center text-gray-600">
                    Belum ada booking
                </div>
            @endif
        </div>

    </div>
</section>

@endsection