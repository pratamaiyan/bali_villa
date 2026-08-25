@extends('layouts.app')

@section('title', 'Daftar Villa - Bali Villa')

@section('content')

<!-- Page Header -->
<section class="bg-gradient-to-r from-amber-500 to-amber-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Daftar Villa di Bali</h1>
        <p class="text-amber-100 mt-2">Pilih villa impian Anda dari koleksi lengkap kami</p>
    </div>
</section>

<!-- Filter & Sort Section -->
<section class="py-8 bg-gray-50 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('villas.index') }}" class="space-y-4">
            
            <!-- Search Bar -->
            <div>
                <input 
                    type="text" 
                    name="search"
                    value="{{ $search ?? '' }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                    placeholder="Cari nama villa atau lokasi..."
                >
            </div>

            <!-- Filter Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Lokasi Filter -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Lokasi</label>
                    <select name="location" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" @if(($location ?? '') === $loc) selected @endif>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Harga Filter -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Harga (per malam)</label>
                    <select name="sort_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                        <option value="">Semua Harga</option>
                        <option value="price_asc" @if(($sort_by ?? '') === 'price_asc') selected @endif>Harga Termurah</option>
                        <option value="price_desc" @if(($sort_by ?? '') === 'price_desc') selected @endif>Harga Termahal</option>
                    </select>
                </div>

                <!-- Rating Filter -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Rating</label>
                    <select name="min_rating" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                        <option value="">Semua Rating</option>
                        <option value="4.5" @if(($min_rating ?? '') === '4.5') selected @endif>4.5+</option>
                        <option value="4.6" @if(($min_rating ?? '') === '4.6') selected @endif>4.6+</option>
                        <option value="4.7" @if(($min_rating ?? '') === '4.7') selected @endif>4.7+</option>
                        <option value="4.8" @if(($min_rating ?? '') === '4.8') selected @endif>4.8+</option>
                        <option value="4.9" @if(($min_rating ?? '') === '4.9') selected @endif>4.9+</option>
                    </select>
                </div>

                <!-- Sort -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Urutkan</label>
                    <select name="sort_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                        <option value="name" @if(($sort_by ?? '') === 'name') selected @endif>Rekomendasi</option>
                        <option value="price_asc" @if(($sort_by ?? '') === 'price_asc') selected @endif>Harga Termurah</option>
                        <option value="price_desc" @if(($sort_by ?? '') === 'price_desc') selected @endif>Harga Termahal</option>
                        <option value="rating" @if(($sort_by ?? '') === 'rating') selected @endif>Rating Tertinggi</option>
                    </select>
                </div>
            </div>

            <!-- Submit & Reset Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-amber-500 text-white font-bold py-2 rounded-lg hover:bg-amber-600 transition">
                    Cari
                </button>
                <a href="{{ route('villas.index') }}" class="flex-1 bg-gray-300 text-gray-900 font-bold py-2 rounded-lg hover:bg-gray-400 transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>
</section>
<!-- Villa Grid -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-gray-600 mb-8">Menampilkan 12 dari 150 villa</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @if($villas->where('id', 1)->count() > 0)
            <!-- Villa Card 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1766937754720-4d30de201fd1?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Villa 1" class="w-full h-64 object-cover">
                    <div class="absolute top-4 right-4 bg-amber-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center space-x-1">
                        <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-4 h-4">
                        <span>4.8</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Villa Tropical Paradise</h3>
                    <p class="text-gray-600 text-sm mb-3 flex items-center">
                        <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
                        Ubud, Bali
                    </p>
                    <p class="text-gray-700 text-sm mb-4">Rumah mewah dengan pemandangan alam yang menakjubkan, private pool, dan garden yang luas.</p>
                    
                    <!-- Amenities -->
                    <div class="grid grid-cols-3 gap-2 mb-4 text-sm text-gray-600">
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bedroom.png') }}" alt="Bedroom" class="w-4 h-4">
                            <span>3 Kamar</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-4 h-4">
                            <span>2 Kamar Mandi</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/group.png') }}" alt="Group" class="w-4 h-4">
                            <span>6 Orang</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-amber-500">Rp 500K</span>
                        <span class="text-sm text-gray-500">/malam</span>
                    </div>
                    <a href="/villa-detail/1" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-amber-600 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endif

           @if($villas->where('id', 2)->count() > 0)
            <!-- Villa Card 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=500&h=300&fit=crop" alt="Villa 2" class="w-full h-64 object-cover">
                    <div class="absolute top-4 right-4 bg-amber-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center space-x-1">
                        <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-4 h-4">
                        <span>4.9</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Villa Beachfront Luxury</h3>
                    <p class="text-gray-600 text-sm mb-3 flex items-center">
                        <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
                        Seminyak, Bali
                    </p>
                    <p class="text-gray-700 text-sm mb-4">Villa mewah tepi pantai dengan akses langsung ke pantai pasir putih, restoran mewah nearby.</p>
                    
                    <div class="grid grid-cols-3 gap-2 mb-4 text-sm text-gray-600">
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bedroom.png') }}" alt="Bedroom" class="w-4 h-4">
                            <span>4 Kamar</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-4 h-4">
                            <span>3 Kamar Mandi</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/group.png') }}" alt="Group" class="w-4 h-4">
                            <span>8 Orang</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-amber-500">Rp 750K</span>
                        <span class="text-sm text-gray-500">/malam</span>
                    </div>
                    <a href="/villa-detail/2" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-amber-600 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endif

            @if($villas->where('id', 3)->count() > 0)
            <!-- Villa Card 3 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=500&h=300&fit=crop" alt="Villa 3" class="w-full h-64 object-cover">
                    <div class="absolute top-4 right-4 bg-amber-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center space-x-1">
                        <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-4 h-4">
                        <span>4.7</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Villa Mountain View</h3>
                    <p class="text-gray-600 text-sm mb-3 flex items-center">
                        <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
                        Kuta, Bali
                    </p>
                    <p class="text-gray-700 text-sm mb-4">Villa tersembunyi dengan pemandangan gunung spektakuler, infinity pool, dan spa pribadi.</p>
                    
                    <div class="grid grid-cols-3 gap-2 mb-4 text-sm text-gray-600">
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bedroom.png') }}" alt="Bedroom" class="w-4 h-4">
                            <span>3 Kamar</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-4 h-4">
                            <span>2 Kamar Mandi</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/group.png') }}" alt="Group" class="w-4 h-4">
                            <span>6 Orang</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-amber-500">Rp 600K</span>
                        <span class="text-sm text-gray-500">/malam</span>
                    </div>
                    <a href="/villa-detail/3" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-amber-600 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endif

            @if($villas->where('id', 4)->count() > 0)
            <!-- Villa Card 4 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop" alt="Villa 4" class="w-full h-64 object-cover">
                    <div class="absolute top-4 right-4 bg-amber-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center space-x-1">
                        <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-4 h-4">
                        <span>4.6</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Villa Garden Sanctuary</h3>
                    <p class="text-gray-600 text-sm mb-3 flex items-center">
                        <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
                        Ubud, Bali
                    </p>
                    <p class="text-gray-700 text-sm mb-4">Villa dengan taman tropis yang indah, kolam renang infinity, akses ke hutan tradisional.</p>
                    
                    <div class="grid grid-cols-3 gap-2 mb-4 text-sm text-gray-600">
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bedroom.png') }}" alt="Bedroom" class="w-4 h-4">
                            <span>5 Kamar</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-4 h-4">
                            <span>4 Kamar Mandi</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/group.png') }}" alt="Group" class="w-4 h-4">
                            <span>10 Orang</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-amber-500">Rp 1M</span>
                        <span class="text-sm text-gray-500">/malam</span>
                    </div>
                    <a href="/villa-detail/4" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-amber-600 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endif

           @if($villas->where('id', 5)->count() > 0)
            <!-- Villa Card 5 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.pexels.com/photos/2476632/pexels-photo-2476632.jpeg" alt="Villa 5" class="w-full h-64 object-cover">
                    <div class="absolute top-4 right-4 bg-amber-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center space-x-1">
                        <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-4 h-4">
                        <span>4.8</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Villa Ocean Breeze</h3>
                    <p class="text-gray-600 text-sm mb-3 flex items-center">
                        <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
                        Sanur, Bali
                    </p>
                    <p class="text-gray-700 text-sm mb-4">Villa tepi laut dengan suara ombak yang menenangkan, private beach access, water sports available.</p>
                    
                    <div class="grid grid-cols-3 gap-2 mb-4 text-sm text-gray-600">
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bedroom.png') }}" alt="Bedroom" class="w-4 h-4">
                            <span>4 Kamar</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-4 h-4">
                            <span>3 Kamar Mandi</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/group.png') }}" alt="Group" class="w-4 h-4">
                            <span>8 Orang</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-amber-500">Rp 850K</span>
                        <span class="text-sm text-gray-500">/malam</span>
                    </div>
                    <a href="/villa-detail/5" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-amber-600 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endif

           @if($villas->where('id', 6)->count() > 0)
            <!-- Villa Card 6 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.pexels.com/photos/28300250/pexels-photo-28300250.jpeg" alt="Villa 6" class="w-full h-64 object-cover">
                    <div class="absolute top-4 right-4 bg-amber-500 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center space-x-1">
                        <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-4 h-4">
                        <span>4.5</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Villa Zen Retreat</h3>
                    <p class="text-gray-600 text-sm mb-3 flex items-center">
                        <img src="{{ asset('image/location.png') }}" alt="Location" class="w-4 h-4 mr-2">
                        Ubud, Bali
                    </p>
                    <p class="text-gray-700 text-sm mb-4">Villa dengan konsep minimalis modern, yoga room, meditation area, dan spa treatment package tersedia.</p>
                    
                    <div class="grid grid-cols-3 gap-2 mb-4 text-sm text-gray-600">
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bedroom.png') }}" alt="Bedroom" class="w-4 h-4">
                            <span>2 Kamar</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-4 h-4">
                            <span>2 Kamar Mandi</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <img src="{{ asset('image/group.png') }}" alt="Group" class="w-4 h-4">
                            <span>4 Orang</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-amber-500">Rp 400K</span>
                        <span class="text-sm text-gray-500">/malam</span>
                    </div>
                    <a href="/villa-detail/6" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-amber-600 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>

        </div>
        @endif

             <!-- Pagination -->
            <div class="mt-12 flex justify-center items-center space-x-2">
                {{ $villas->appends(request()->query())->links('pagination::simple-bootstrap-4') }}
            </div>
@endsection