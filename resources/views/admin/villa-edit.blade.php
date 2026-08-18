@extends('layouts.app')

@section('title', 'Edit Villa - Admin')

@section('content')

<section class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <a href="{{ route('admin.villas') }}" class="inline-flex items-center text-amber-500 hover:text-amber-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Villas
        </a>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Edit Villa: {{ $villa->name }}</h1>
            <p class="text-gray-600">Update informasi villa ini</p>
        </div>

        <!-- Error Message -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form method="POST" action="{{ route('admin.villa.update', $villa->id) }}" class="space-y-6">
                @csrf

                <!-- Basic Information -->
                <div class="border-b pb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Informasi Dasar</h2>
                    
                    <!-- Name -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Nama Villa</label>
                        <input 
                            type="text" 
                            name="name"
                            value="{{ old('name', $villa->name) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('name') border-red-500 @enderror"
                            placeholder="Contoh: Luxury Villa Ubud"
                            required
                        >
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Lokasi</label>
                        <input 
                            type="text" 
                            name="location"
                            value="{{ old('location', $villa->location) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('location') border-red-500 @enderror"
                            placeholder="Contoh: Ubud, Bali"
                            required
                        >
                        @error('location')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                        <textarea 
                            name="description"
                            rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('description') border-red-500 @enderror"
                            placeholder="Jelaskan detail villa ini..."
                            required
                        >{{ old('description', $villa->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Pricing & Capacity -->
                <div class="border-b pb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Harga & Kapasitas</h2>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Harga per Malam (Rp)</label>
                            <input 
                                type="number" 
                                name="price_per_night"
                                value="{{ old('price_per_night', $villa->price_per_night) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('price_per_night') border-red-500 @enderror"
                                placeholder="500000"
                                required
                            >
                            @error('price_per_night')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Capacity -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Kapasitas (Orang)</label>
                            <input 
                                type="number" 
                                name="capacity"
                                value="{{ old('capacity', $villa->capacity) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('capacity') border-red-500 @enderror"
                                placeholder="4"
                                required
                            >
                            @error('capacity')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Bedrooms -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Kamar Tidur</label>
                            <input 
                                type="number" 
                                name="bedrooms"
                                value="{{ old('bedrooms', $villa->bedrooms) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('bedrooms') border-red-500 @enderror"
                                placeholder="2"
                                required
                            >
                            @error('bedrooms')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bathrooms -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Kamar Mandi</label>
                            <input 
                                type="number" 
                                name="bathrooms"
                                value="{{ old('bathrooms', $villa->bathrooms) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('bathrooms') border-red-500 @enderror"
                                placeholder="2"
                                required
                            >
                            @error('bathrooms')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="border-b pb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Informasi Tambahan</h2>
                    
                    <!-- Image URL -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Image URL (Optional)</label>
                        <input 
                            type="url" 
                            name="image_url"
                            value="{{ old('image_url', $villa->image_url) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('image_url') border-red-500 @enderror"
                            placeholder="https://example.com/image.jpg"
                        >
                        @error('image_url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        
                        @if($villa->image_url)
                            <div class="mt-3">
                                <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" class="w-32 h-32 object-cover rounded-lg">
                            </div>
                        @endif
                    </div>

                    <!-- Amenities -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Fasilitas (Optional)</label>
                        <textarea 
                            name="amenities"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('amenities') border-red-500 @enderror"
                            placeholder="Contoh: WiFi, Air Conditioner, Kolam Renang, Dapur, etc"
                        >{{ old('amenities', $villa->amenities) }}</textarea>
                        @error('amenities')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rules -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Peraturan Villa (Optional)</label>
                        <textarea 
                            name="rules"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('rules') border-red-500 @enderror"
                            placeholder="Contoh: Tidak boleh bising setelah jam 10 malam, etc"
                        >{{ old('rules', $villa->rules) }}</textarea>
                        @error('rules')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cancellation Policy -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Kebijakan Pembatalan (Optional)</label>
                        <textarea 
                            name="cancellation_policy"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('cancellation_policy') border-red-500 @enderror"
                            placeholder="Contoh: Gratis pembatalan hingga 7 hari sebelum check-in, etc"
                        >{{ old('cancellation_policy', $villa->cancellation_policy) }}</textarea>
                        @error('cancellation_policy')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Is Active -->
                    <div>
                        <label class="flex items-center space-x-2">
                            <input 
                                type="checkbox" 
                                name="is_active"
                                value="1"
                                class="w-4 h-4 text-amber-500 rounded focus:ring-amber-500"
                                @if(old('is_active', $villa->is_active)) checked @endif
                            >
                            <span class="text-sm font-semibold text-gray-700">Villa Aktif</span>
                        </label>
                    </div>
                </div>

                <!-- Villa Stats -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-gray-900 mb-3">Statistik Villa</h3>
                    <div class="grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">Rating</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $villa->rating }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Reviews</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $villa->review_count }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Dibuat</p>
                            <p class="text-sm font-bold text-gray-900">{{ $villa->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex gap-3">
                    <button 
                        type="submit" 
                        class="flex-1 bg-amber-500 text-white font-bold py-3 rounded-lg hover:bg-amber-600 transition"
                    >
                        Update Villa
                    </button>
                    <a href="{{ route('admin.villas') }}" class="flex-1 bg-gray-500 text-white font-bold py-3 rounded-lg hover:bg-gray-600 transition text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</section>

@endsection