@extends('layouts.app')

@section('title', 'Profil Saya - Bali Villa')

@section('content')

<section class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <a href="/" class="inline-flex items-center text-amber-500 hover:text-amber-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Home
        </a>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Profil Saya</h1>
            <p class="text-gray-600">Kelola informasi profil Anda</p>
        </div>

        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ $message }}
            </div>
        @endif

        <!-- Profile Card -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            
            <!-- Profile Header -->
            <div class="mb-8 flex items-center space-x-4 border-b pb-8">
                <div class="w-16 h-16 bg-amber-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ Auth::user()->name }}</h2>
                    <p class="text-gray-600">{{ Auth::user()->email }}</p>
                    <p class="text-sm text-gray-500 mt-1">Member sejak {{ Auth::user()->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="space-y-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <p class="px-4 py-2 bg-gray-50 rounded-lg text-gray-900">{{ Auth::user()->name }}</p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <p class="px-4 py-2 bg-gray-50 rounded-lg text-gray-900">{{ Auth::user()->email }}</p>
                    </div>

                    <!-- Telepon -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                        <p class="px-4 py-2 bg-gray-50 rounded-lg text-gray-900">{{ Auth::user()->phone }}</p>
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Akun</label>
                        <p class="px-4 py-2 bg-gray-50 rounded-lg text-gray-900 capitalize">
                            @if(Auth::user()->role === 'admin')
                                <span class="text-blue-600 font-bold">Administrator</span>
                            @else
                                <span class="text-amber-600 font-bold">Customer</span>
                            @endif
                        </p>
                    </div>

                </div>
            </div>

            <!-- Email Verification -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
                <div class="flex items-start space-x-3">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-blue-900">Email Terverifikasi</h3>
                        <p class="text-blue-800 text-sm">Email Anda sudah dikonfirmasi dan terverifikasi</p>
                    </div>
                </div>
            </div>

            <!-- Booking Statistics -->
            <div class="border-t pt-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Statistik Booking</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Total Bookings -->
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <p class="text-gray-600 text-sm mb-2">Total Booking</p>
                        <p class="text-4xl font-bold text-gray-900">{{ Auth::user()->bookings()->count() }}</p>
                    </div>

                    <!-- Active Bookings -->
                    <div class="bg-amber-50 rounded-lg p-6 text-center">
                        <p class="text-gray-600 text-sm mb-2">Booking Aktif</p>
                        <p class="text-4xl font-bold text-amber-600">
                            {{ Auth::user()->bookings()->where('status', '!=', 'completed')->where('status', '!=', 'cancelled')->count() }}
                        </p>
                    </div>

                    <!-- Total Spent -->
                    <div class="bg-green-50 rounded-lg p-6 text-center">
                        <p class="text-gray-600 text-sm mb-2">Total Pengeluaran</p>
                        <p class="text-2xl font-bold text-green-600">Rp {{ number_format(Auth::user()->bookings()->sum('total_price') / 1000000, 1) }}M</p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="border-t pt-8 mt-8 flex gap-4">
                <a href="{{ route('bookings') }}" class="flex-1 bg-amber-500 text-white font-bold py-3 rounded-lg hover:bg-amber-600 transition text-center">
                    Lihat Booking Saya
                </a>
                <a href="/" class="flex-1 bg-gray-300 text-gray-900 font-bold py-3 rounded-lg hover:bg-gray-400 transition text-center">
                    Kembali
                </a>
            </div>
        </div>

    </div>
</section>

@endsection