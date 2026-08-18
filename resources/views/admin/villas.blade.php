@extends('layouts.app')

@section('title', 'Villas - Bali Villa')

@section('content')

<section class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Temukan Villa Impian Anda</h1>
            <p class="text-gray-600">Pilih dari koleksi villa terbaik kami di Bali</p>
        </div>

        

        <!-- Results Count -->
        <div class="mb-6">
            <p class="text-gray-600">
                Menampilkan <span class="font-bold">{{ $villas->count() }}</span> dari <span class="font-bold">{{ $villas->total() }}</span> villa
            </p>
        </div>

        <!-- Villas Grid -->
        @if($villas->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($villas as $villa)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                        
                        <!-- Image -->
                        @if($villa->image_url)
                            <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                                No Image
                            </div>
                        @endif

                        <!-- Content -->
                        <div class="p-6">
                            <!-- Rating & Location -->
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">{{ $villa->name }}</h3>
                                    <div class="flex items-center text-sm text-gray-600 mt-1">
                                        <img src="{{ asset('images/location.png') }}" alt="Location" class="w-4 h-4 mr-1">
                                        {{ $villa->location }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center space-x-1">
                                        <span class="text-lg font-bold text-gray-900">{{ $villa->rating }}</span>
                                        <span class="text-yellow-500">★</span>
                                    </div>
                                    <p class="text-xs text-gray-600">({{ $villa->review_count }})</p>
                                </div>
                            </div>

                            <!-- Amenities -->
                            <div class="grid grid-cols-3 gap-2 mb-4 text-sm text-gray-600 border-y py-3">
                                <div class="text-center">
                                    <img src="{{ asset('images/bedroom.png') }}" alt="Bedroom" class="w-5 h-5 mx-auto mb-1">
                                    <p class="text-xs">{{ $villa->bedrooms }} kamar</p>
                                </div>
                                <div class="text-center">
                                    <img src="{{ asset('images/bath.png') }}" alt="Bath" class="w-5 h-5 mx-auto mb-1">
                                    <p class="text-xs">{{ $villa->bathrooms }} mandi</p>
                                </div>
                                <div class="text-center">
                                    <img src="{{ asset('images/group.png') }}" alt="Group" class="w-5 h-5 mx-auto mb-1">
                                    <p class="text-xs">{{ $villa->capacity }} orang</p>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="mb-4">
                                <p class="text-2xl font-bold text-amber-600">Rp {{ number_format($villa->price_per_night, 0, ',', '.') }}</p>
                                <p class="text-sm text-gray-600">per malam</p>
                            </div>

                            <!-- Description -->
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $villa->description }}</p>

                            <!-- Button -->
                            <a href="{{ route('villa.detail', $villa->id) }}" class="block w-full bg-amber-500 text-white font-bold py-2 rounded-lg hover:bg-amber-600 transition text-center">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $villas->appends(request()->query())->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <img src="{{ asset('images/find.png') }}" alt="No Villas" class="w-24 h-24 mx-auto mb-4">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak Ada Villa</h3>
                <p class="text-gray-600 mb-6">Coba ubah filter pencarian Anda</p>
                <a href="{{ route('villas.index') }}" class="inline-block bg-amber-500 text-white px-8 py-3 rounded-lg hover:bg-amber-600 transition font-bold">
                    Reset Filter
                </a>
            </div>
        @endif

    </div>
</section>

@endsection