@extends('layouts.app')

@section('title', 'Home - Bali Villa')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-r from-amber-500 to-amber-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold mb-6">Temukan Villa Impian Anda di Bali</h1>
        <p class="text-xl mb-8 text-amber-100">Pesan villa terbaik dengan harga terjangkau dan layanan terpercaya</p>
        <a href="/villas" class="bg-white text-amber-600 px-8 py-3 rounded-lg font-bold hover:bg-amber-50 transition">
            Mulai Pesan Sekarang
        </a>
    </div>
</section>

<!-- Search/Filter Section -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-center">Cari Villa Sesuai Kebutuhan Anda</h2>
            
            <form class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Lokasi -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Lokasi</label>
                    <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <option>Semua Lokasi</option>
                        <option>Ubud</option>
                        <option>Seminyak</option>
                        <option>Kuta</option>
                        <option>Sanur</option>
                    </select>
                </div>

                <!-- Check-in -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Check-in</label>
                    <input type="date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <!-- Check-out -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Check-out</label>
                    <input type="date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <!-- Tombol Cari -->
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-amber-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-amber-600 transition">
                        Cari Villa
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Featured Villas Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold mb-2 text-center">Villa Unggulan Kami</h2>
        <p class="text-gray-600 text-center mb-12">Pilihan terbaik dari ribuan villa di Bali</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
           <!-- Villa Card 1 -->
<div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
    <img src="https://images.unsplash.com/photo-1766937754720-4d30de201fd1?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Villa 1" class="w-full h-64 object-cover">
    <div class="p-6">
        <h3 class="text-xl font-bold mb-2">Villa Tropical Paradise</h3>
        <p class="text-gray-600 text-sm mb-4 flex items-center">
            <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
            Ubud, Bali
        </p>
        <p class="text-gray-700 mb-4">Rumah mewah dengan pemandangan alam yang menakjubkan, private pool, dan garden yang luas.</p>
        <div class="flex justify-between items-center">
            <span class="text-2xl font-bold text-amber-500">Rp 500K</span>
            <span class="text-sm text-gray-500">/malam</span>
        </div>
        <a href="/villa-detail/1" class="mt-4 block text-center btn-primary">Lihat Detail</a>
    </div>
</div>

<!-- Villa Card 2 -->
<div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=500&h=300&fit=crop" alt="Villa 2" class="w-full h-64 object-cover">
    <div class="p-6">
        <h3 class="text-xl font-bold mb-2">Villa Beachfront Luxury</h3>
        <p class="text-gray-600 text-sm mb-4 flex items-center">
            <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
            Seminyak, Bali
        </p>
        <p class="text-gray-700 mb-4">Villa mewah tepi pantai dengan akses langsung ke pantai pasir putih, akses ke restoran mewah.</p>
        <div class="flex justify-between items-center">
            <span class="text-2xl font-bold text-amber-500">Rp 750K</span>
            <span class="text-sm text-gray-500">/malam</span>
        </div>
        <a href="/villa-detail/2" class="mt-4 block text-center btn-primary">Lihat Detail</a>
    </div>
</div>

<!-- Villa Card 3 -->
<div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=500&h=300&fit=crop" alt="Villa 3" class="w-full h-64 object-cover">
    <div class="p-6">
        <h3 class="text-xl font-bold mb-2">Villa Mountain View</h3>
        <p class="text-gray-600 text-sm mb-4 flex items-center">
            <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
            Kuta, Bali
        </p>
        <p class="text-gray-700 mb-4">Villa tersembunyi dengan pemandangan gunung yang spektakuler, infinity pool, dan spa pribadi.</p>
        <div class="flex justify-between items-center">
            <span class="text-2xl font-bold text-amber-500">Rp 600K</span>
            <span class="text-sm text-gray-500">/malam</span>
        </div>
        <a href="/villa-detail/3" class="mt-4 block text-center btn-primary">Lihat Detail</a>
    </div>
</div>
        </div>

        <div class="text-center mt-12">
            <a href="/villas" class="bg-amber-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-amber-600 transition">
                Lihat Semua Villa
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold mb-12 text-center">Mengapa Memilih Kami?</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="text-center">
                <div class="mb-4 flex justify-center">
                    <img src="{{ asset('image/medal.png') }}" alt="Villa Terpercaya" class="w-16 h-16">
                </div>
                <h3 class="text-xl font-bold mb-2">Villa Terpercaya</h3>
                <p class="text-gray-600">Semua villa sudah diverifikasi dan memiliki rating tinggi dari ribuan tamu yang puas.</p>
            </div>

            <!-- Feature 2 -->
            <div class="text-center">
                <div class="mb-4 flex justify-center">
                    <img src="{{ asset('image/wallet.png') }}" alt="Harga Terjangkau" class="w-16 h-16">
                </div>
                <h3 class="text-xl font-bold mb-2">Harga Terjangkau</h3>
                <p class="text-gray-600">Kami menjamin harga terbaik dengan berbagai pilihan pembayaran yang fleksibel.</p>
            </div>

            <!-- Feature 3 -->
            <div class="text-center">
                <div class="mb-4 flex justify-center">
                    <img src="{{ asset('image/shield.png') }}" alt="Keamanan Terjamin" class="w-16 h-16">
                </div>
                <h3 class="text-xl font-bold mb-2">Keamanan Terjamin</h3>
                <p class="text-gray-600">Transaksi Anda dilindungi dengan teknologi enkripsi terkini dan garansi uang kembali.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-amber-500 to-amber-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold mb-4">Siap Menemukan Villa Impian Anda?</h2>
        <p class="text-xl mb-8 text-amber-100">Jangan lewatkan kesempatan untuk merasakan pengalaman menginap yang tak terlupakan</p>
        <a href="/villas" class="bg-white text-amber-600 px-8 py-3 rounded-lg font-bold hover:bg-amber-50 transition inline-block">
            Mulai Pesan Sekarang
        </a>
    </div>
</section>

@endsection