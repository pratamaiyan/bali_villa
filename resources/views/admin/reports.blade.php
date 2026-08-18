@extends('layouts.app')

@section('title', 'Reports & Analytics - Admin')

@section('content')

<section class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Reports & Analytics</h1>
                <p class="text-gray-600">Analisis data dan performa Bali Villa</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Total Revenue -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Revenue</p>
                        <p class="text-3xl font-bold text-amber-600">Rp {{ number_format($totalRevenue / 1000000, 1) }}M</p>
                    </div>
                    <!-- Pastikan folder 'images' atau 'image' sudah benar -->
                    <img src="{{ asset('image/wallet.png') }}" alt="Revenue" class="w-16 h-16 opacity-30">
                </div>
            </div>

            <!-- Total Bookings -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Bookings</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalBookings }}</p>
                    </div>
                    <img src="{{ asset('image/calendar-outline.png') }}" alt="Bookings" class="w-16 h-16 opacity-30">
                </div>
            </div>

            <!-- Total Users -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Users</p>
                        <p class="text-3xl font-bold text-green-600">{{ $totalUsers }}</p>
                    </div>
                    <img src="{{ asset('image/group.png') }}" alt="Users" class="w-16 h-16 opacity-30">
                </div>
            </div>

            <!-- Cancelled Bookings -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Cancelled Bookings</p>
                        <p class="text-3xl font-bold text-red-600">{{ $cancelledBookings }}</p>
                    </div>
                    <img src="{{ asset('image/cancel-event.png') }}" alt="Cancelled" class="w-16 h-16 opacity-30">
                </div>
            </div>

        </div> <!-- INI ADALAH TAG PENUTUP YANG HILANG SEBELUMNYA -->

        <!-- Booking Status Distribution -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            <!-- Bookings by Status -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Booking Status Distribution</h2>
                <div class="space-y-4">
                    @php
                        $statuses = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
                        $statusColors = [
                            'pending' => 'yellow',
                            'confirmed' => 'green',
                            'completed' => 'blue',
                            'cancelled' => 'red'
                        ];
                    @endphp
                    
                    @foreach($bookingsByStatus as $booking)
                        @php
                            $percentage = $totalBookings > 0 ? ($booking->count / $totalBookings) * 100 : 0;
                            $color = $statusColors[$booking->status] ?? 'gray';
                        @endphp
                        
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="font-semibold text-gray-900">{{ ucfirst($booking->status) }}</span>
                                <span class="text-gray-600">{{ $booking->count }} ({{ number_format($percentage, 1) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div 
                                    class="h-3 rounded-full bg-{{ $color }}-500"
                                    style="width: {{ $percentage }}%"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Performance Metrics</h2>
                <div class="space-y-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600 text-sm mb-1">Conversion Rate</p>
                        @php
                            $conversionRate = $totalUsers > 0 ? ($totalBookings / $totalUsers) * 100 : 0;
                        @endphp
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($conversionRate, 1) }}%</p>
                        <p class="text-xs text-gray-500 mt-2">Bookings per User</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600 text-sm mb-1">Average Booking Value</p>
                        @php
                            $avgBookingValue = $totalBookings > 0 ? $totalRevenue / $totalBookings : 0;
                        @endphp
                        <p class="text-3xl font-bold text-amber-600">Rp {{ number_format($avgBookingValue / 1000, 0, ',', '.') }}K</p>
                        <p class="text-xs text-gray-500 mt-2">Per Booking</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600 text-sm mb-1">Cancellation Rate</p>
                        @php
                            $cancellationRate = $totalBookings > 0 ? ($cancelledBookings / $totalBookings) * 100 : 0;
                        @endphp
                        <p class="text-3xl font-bold text-red-600">{{ number_format($cancellationRate, 1) }}%</p>
                        <p class="text-xs text-gray-500 mt-2">Cancelled Bookings</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Summary Table -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Summary</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-gray-900">Metric</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-900">Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td class="px-6 py-4 text-gray-600">Total Revenue</td>
                            <td class="px-6 py-4 text-right font-bold text-amber-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-6 py-4 text-gray-600">Total Bookings</td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">{{ $totalBookings }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-6 py-4 text-gray-600">Total Users</td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">{{ $totalUsers }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-6 py-4 text-gray-600">Pending Bookings</td>
                            <td class="px-6 py-4 text-right font-bold text-yellow-600">
                                @php echo \App\Models\Booking::where('status', 'pending')->count(); @endphp
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-6 py-4 text-gray-600">Confirmed Bookings</td>
                            <td class="px-6 py-4 text-right font-bold text-green-600">
                                @php echo \App\Models\Booking::where('status', 'confirmed')->count(); @endphp
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-600">Cancelled Bookings</td>
                            <td class="px-6 py-4 text-right font-bold text-red-600">{{ $cancelledBookings }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

@endsection