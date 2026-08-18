@extends('layouts.app')

@section('title', 'Daftar - Bali Villa')

@section('content')

<section class="min-h-screen bg-gray-50 flex items-center justify-center py-12">
    <div class="max-w-md w-full">
        
        <!-- Register Card -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h1>
                <p class="text-gray-600">Bergabunglah dengan ribuan pengguna yang puas</p>
            </div>

            <!-- Error Message -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf
                
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                    <input 
                        type="text" 
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('name') border-red-500 @enderror" 
                        placeholder="Masukkan nama lengkap Anda"
                        required
                    >
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Email</label>
                    <input 
                        type="email" 
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('email') border-red-500 @enderror" 
                        placeholder="Masukkan email Anda"
                        required
                    >
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Nomor Telepon</label>
                    <input 
                        type="tel" 
                        name="phone"
                        value="{{ old('phone') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('phone') border-red-500 @enderror" 
                        placeholder="Contoh: +62 812-3456-7890"
                        required
                    >
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Password</label>
                    <input 
                        type="password" 
                        name="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('password') border-red-500 @enderror" 
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">Password harus mengandung huruf besar, huruf kecil, angka, dan simbol</p>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        name="password_confirmation"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('password_confirmation') border-red-500 @enderror" 
                        placeholder="Ketik ulang password Anda"
                        required
                    >
                    @error('password_confirmation')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-start space-x-2">
                    <input 
                        type="checkbox" 
                        id="agree" 
                        name="agree"
                        class="mt-1 w-4 h-4 text-amber-500 rounded focus:ring-amber-500"
                        required
                    >
                    <label for="agree" class="text-sm text-gray-600">
                        Saya setuju dengan 
                        <a href="#" class="text-amber-500 hover:text-amber-600">Syarat & Ketentuan</a>
                        dan 
                        <a href="#" class="text-amber-500 hover:text-amber-600">Kebijakan Privasi</a>
                    </label>
                </div>

                <!-- Register Button -->
                <button 
                    type="submit" 
                    class="w-full bg-amber-500 text-white font-bold py-3 rounded-lg hover:bg-amber-600 transition"
                >
                    Daftar Sekarang
                </button>
            </form>

            <!-- Divider -->
            <div class="mt-6 relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">atau</span>
                </div>
            </div>

            <!-- Login Link -->
            <div class="mt-8 text-center">
                <p class="text-gray-600">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-amber-500 font-semibold hover:text-amber-600">
                        Masuk di sini
                    </a>
                </p>
            </div>

        </div>

        <!-- Security Info -->
        <div class="mt-8 bg-green-50 border border-green-200 rounded-lg p-4 text-center">
            <p class="text-sm text-green-800">
                ✓ Data Anda aman dan terlindungi dengan enkripsi tingkat bank
            </p>
        </div>

    </div>
</section>

@endsection