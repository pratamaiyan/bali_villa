@extends('layouts.app')

@section('title', 'Detail Villa - Bali Villa')

@section('content')

<!-- Hero Section with Image Gallery -->
<section class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Image & Gallery -->
            <div class="lg:col-span-2">
                <!-- Main Image -->
                <div class="mb-4 rounded-lg overflow-hidden">
                    <img id="mainImage" src="https://images.unsplash.com/photo-1571635685743-db0db8e31d9a?q=80&w=1174&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Villa Main" class="w-full h-96 object-cover">
                </div>

                <!-- Thumbnail Gallery -->
                <div class="grid grid-cols-4 gap-2">
                    <img src="https://images.unsplash.com/photo-1766937754720-4d30de201fd1?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Thumb 1" class="cursor-pointer rounded-lg hover:opacity-70 transition" onclick="changeImage(this.src)">
                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=200&h=150&fit=crop" alt="Thumb 2" class="cursor-pointer rounded-lg hover:opacity-70 transition" onclick="changeImage(this.src)">
                    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=200&h=150&fit=crop" alt="Thumb 3" class="cursor-pointer rounded-lg hover:opacity-70 transition" onclick="changeImage(this.src)">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=200&h=150&fit=crop" alt="Thumb 4" class="cursor-pointer rounded-lg hover:opacity-70 transition" onclick="changeImage(this.src)">
                </div>

                <!-- Villa Info Section -->
                <div class="mt-12">
                    <h1 class="text-4xl font-bold mb-4">Villa Tropical Paradise</h1>
                    
                    <div class="flex items-center space-x-6 mb-6">
                        <div class="flex items-center space-x-2">
                            <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-5 h-5">
                            <span class="text-lg font-semibold">4.8/5.0</span>
                            <span class="text-gray-600">(243 reviews)</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <img src="{{ asset('image/location.png') }}" alt="Location" class="w-5 h-5">
                            <span class="text-gray-700">Ubud, Bali</span>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="grid grid-cols-3 gap-4 mb-8 pb-8 border-b">
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('image/bedroom.png') }}" alt="Bedroom" class="w-6 h-6">
                            <div>
                                <p class="text-gray-600 text-sm">Kamar Tidur</p>
                                <p class="font-bold">3 Kamar</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-6 h-6">
                            <div>
                                <p class="text-gray-600 text-sm">Kamar Mandi</p>
                                <p class="font-bold">2 Kamar Mandi</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('image/group.png') }}" alt="Group" class="w-6 h-6">
                            <div>
                                <p class="text-gray-600 text-sm">Kapasitas</p>
                                <p class="font-bold">6 Orang</p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold mb-4">Tentang Villa Ini</h2>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Villa Tropical Paradise adalah sebuah permata tersembunyi di jantung Ubud yang menawarkan pengalaman menginap yang tak terlupakan. Dengan arsitektur tradisional Bali yang dipadukan dengan kenyamanan modern, villa ini adalah pilihan sempurna untuk liburan impian Anda.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Setiap sudut dirancang dengan cermat untuk memberikan suasana yang tenang dan mewah. Dari private pool yang menghadap ke taman hijau, hingga interior yang elegan, semua detail telah dipikirkan untuk kenyamanan maksimal Anda.
                        </p>
                    </div>

                    <!-- Facilities -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold mb-4">Fasilitas</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/swimming-pool.png') }}" alt="Swimming Pool" class="w-6 h-6">
                                <span>Private Pool</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/kitchen-table.png') }}" alt="Kitchen" class="w-6 h-6">
                                <span>Dapur Lengkap</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/computer.png') }}" alt="TV" class="w-6 h-6">
                                <span>Smart TV</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/wifi.png') }}" alt="WiFi" class="w-6 h-6">
                                <span>WiFi Gratis</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/air-conditioner.png') }}" alt="AC" class="w-6 h-6">
                                <span>AC & Heater</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/yoga.png') }}" alt="Yoga" class="w-6 h-6">
                                <span>Yoga Room</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/bath.png') }}" alt="Bath" class="w-6 h-6">
                                <span>Bathtub Mewah</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/restaurant.png') }}" alt="Restaurant" class="w-6 h-6">
                                <span>Dining Area</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('image/badge.png') }}" alt="Security" class="w-6 h-6">
                                <span>24/7 Security</span>
                            </div>
                        </div>
                    </div>

                    <!-- House Rules -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold mb-4">Peraturan Villa</h2>
                        <ul class="space-y-2 text-gray-700">
                            <li>✓ Check-in: 14:00 | Check-out: 11:00</li>
                            <li>✓ Tidak ada pesta atau acara besar</li>
                            <li>✓ Dilarang merokok di dalam ruangan</li>
                            <li>✓ Hewan peliharaan tidak diperbolehkan</li>
                            <li>✓ Ganti seprai setiap 3 hari</li>
                            <li>✓ Cleaning service tersedia setiap hari</li>
                        </ul>
                    </div>

                    <!-- Cancellation Policy -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
                        <h3 class="font-bold text-blue-900 mb-2">Kebijakan Pembatalan</h3>
                        <p class="text-sm text-blue-800">
                            Pembatalan gratis hingga 7 hari sebelum check-in. Pembatalan kurang dari 7 hari akan dikenakan biaya 50% dari total harga.
                        </p>
                    </div>

                </div>
            </div>

                    <!-- Booking Sidebar -->
          
                    <div class="bg-white rounded-lg shadow-lg p-6 sticky top-24 h-fit">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Pesan Villa Ini</h3>
    
                    <!-- Success Message -->
                    @if ($message = Session::get('success'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
                            {{ $message }}
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Booking Form -->
                    <form method="POST" action="{{ route('booking.store') }}" class="space-y-4">
                        @csrf

                        <!-- Hidden Fields -->
                        <input type="hidden" name="villa_name" value="Luxury Villa Ubud">
                        <input type="hidden" name="villa_location" value="Ubud, Bali">
                        <input type="hidden" name="price_per_night" value="500000">

                    <!-- Check-in Date -->
                   <div>
                        <label class="block text-sm font-semibold mb-2">Check-in</label>
                        <input 
                            type="date" 
                            name="check_in_date"
                            value="{{ old('check_in_date') }}"
                            onchange="calculatePrice()"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('check_in_date') border-red-500 @enderror"
                            required
                        >
                        @error('check_in_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Check-out Date -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Check-out</label>
                        <input 
                            type="date" 
                            name="check_out_date"
                            value="{{ old('check_out_date') }}"
                            onchange="calculatePrice()"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('check_out_date') border-red-500 @enderror"
                            required
                        >
                        @error('check_out_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                   
                    <!-- Number of Guests -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Jumlah Tamu</label>
                        <select 
                            name="number_of_guests"
                            value="{{ old('number_of_guests') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('number_of_guests') border-red-500 @enderror"
                            required>
                            <option value="">Pilih jumlah tamu</option>
                            <option value="1">1 Tamu</option>
                            <option value="2">2 Tamu</option>
                            <option value="3">3 Tamu</option>
                            <option value="4">4 Tamu</option>
                            <option value="5">5 Tamu</option>
                            <option value="6">6 Tamu</option>
                            <option value="7">7 Tamu</option>
                            <option value="8">8+ Tamu</option>
                        </select>
                        @error('number_of_guests')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Special Requests -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Permintaan Khusus (Opsional)</label>
                        <textarea 
                            name="special_requests"
                            rows="3"
                            value="{{ old('special_requests') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 @error('special_requests') border-red-500 @enderror"
                            placeholder="Contoh: Butuh crib, highchair, dll"
                        ></textarea>
                        @error('special_requests')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                  <!-- Price Breakdown -->
                    <div class="bg-gray-100 p-4 rounded-lg">
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Rp 500K × <span id="nights1">0</span> malam</span>
                                <span class="font-semibold" id="subtotal1">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Biaya layanan</span>
                                <span class="font-semibold">Rp 75K</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Pajak & biaya</span>
                                <span class="font-semibold">Rp 75K</span>
                            </div>
                            <hr class="my-2">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total</span>
                                <span class="text-amber-500" id="totalPrice1">Rp 0</span>
                            </div>
                        </div>
                    </div>

                <!-- JavaScript untuk Kalkulasi Harga (Form) -->
                <script>
                    const pricePerNight = 500000;
                    const serviceFee = 75000;
                    const taxFee = 75000;

                    function calculatePriceForm() {
                        const checkInInput = document.querySelector('input[name="check_in_date"]');
                        const checkOutInput = document.querySelector('input[name="check_out_date"]');
                        const nightsSpan = document.getElementById('nights1');
                        const subtotalSpan = document.getElementById('subtotal1');
                        const totalPriceSpan = document.getElementById('totalPrice1');

                        if (!checkInInput.value || !checkOutInput.value) return;

                        const checkIn = new Date(checkInInput.value);
                        const checkOut = new Date(checkOutInput.value);
                        const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));

                        if (nights > 0) {
                            const subtotal = nights * pricePerNight;
                            const totalPrice = subtotal + serviceFee + taxFee;
                            
                            nightsSpan.textContent = nights;
                            subtotalSpan.textContent = 'Rp ' + (subtotal / 1000).toLocaleString('id-ID') + 'K';
                            totalPriceSpan.textContent = 'Rp ' + (totalPrice / 1000).toLocaleString('id-ID') + 'K';
                        }
                    }

                    document.addEventListener('DOMContentLoaded', calculatePriceForm);
                    document.querySelector('input[name="check_in_date"]').addEventListener('change', calculatePriceForm);
                    document.querySelector('input[name="check_out_date"]').addEventListener('change', calculatePriceForm);
                </script>

                <!-- Book Button -->
                <button 
                    type="submit" 
                    class="w-full bg-amber-500 text-white font-bold py-3 rounded-lg hover:bg-amber-600 transition">
                    Pesan Sekarang
                </button>
            </form>

                <!-- Info -->
                <p class="text-xs text-gray-500 text-center mt-4">
                    Anda akan diarahkan ke halaman konfirmasi setelah submit form ini
                </p>
            </div>

                    <!-- Host Info -->
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="font-bold mb-3">Informasi Pemilik</h3>
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-amber-200 rounded-full flex items-center justify-center">
                                <img src="{{ asset('image/young-man.png') }}" alt="Host" class="w-8 h-8">
                            </div>
                            <div>
                                <p class="font-semibold">Budi Santoso</p>
                                <p class="text-sm text-gray-600">Member sejak 2020</p>
                                <div class="flex items-center space-x-1 mt-1">
                                    <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-4 h-4">
                                    <span class="text-sm text-amber-500 font-semibold">4.8/5.0</span>
                                </div>
                            </div>
                        </div>
                        <button class="w-full bg-gray-200 text-gray-800 font-semibold py-2 rounded-lg hover:bg-gray-300 transition mt-3">
                            Hubungi Pemilik
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold mb-8">Review dari Tamu</h2>

        <div class="space-y-6">
            <!-- Review 1 -->
            <div class="bg-white rounded-lg p-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center">
                        <img src="{{ asset('image/traveler.png') }}" alt="Traveler" class="w-8 h-8">
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-bold">John Doe</p>
                                <p class="text-sm text-gray-600">Diposting 2 bulan lalu</p>
                            </div>
                            <div class="flex items-center space-x-1">
                                <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-5 h-5">
                                <span class="text-amber-500 font-semibold">5/5</span>
                            </div>
                        </div>
                        <p class="text-gray-700">Villa yang luar biasa! Pemandangan indah, staff yang ramah, dan fasilitas yang lengkap. Kami sangat merekomendasikan villa ini untuk liburan keluarga. Pasti akan kembali lagi!</p>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-white rounded-lg p-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center">
                        <img src="{{ asset('image/tourist.png') }}" alt="Tourist" class="w-8 h-8">
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-bold">Maria Garcia</p>
                                <p class="text-sm text-gray-600">Diposting 1 bulan lalu</p>
                            </div>
                            <div class="flex items-center space-x-1">
                                <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-5 h-5">
                                <span class="text-amber-500 font-semibold">4.8/5</span>
                            </div>
                        </div>
                        <p class="text-gray-700">Pengalaman menginap yang sangat menyenangkan. Pool pribadi kami yang favorit. Hanya masalah kecil dengan WiFi yang sempat disconnect, tapi sudah diperbaiki dengan cepat oleh tim support.</p>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-white rounded-lg p-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-purple-200 rounded-full flex items-center justify-center">
                        <img src="{{ asset('image/manager.png') }}" alt="Manager" class="w-8 h-8">
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-bold">Ahmad Wijaya</p>
                                <p class="text-sm text-gray-600">Diposting 3 minggu lalu</p>
                            </div>
                            <div class="flex items-center space-x-1">
                                <img src="{{ asset('image/rating.png') }}" alt="Rating" class="w-5 h-5">
                                <span class="text-amber-500 font-semibold">4.7/5</span>
                            </div>
                        </div>
                        <p class="text-gray-700">Villa yang nyaman dan tenang, cocok untuk istirahat dan relaksasi. Lokasi strategis dekat dengan restoran lokal dan toko-toko. Harga sebanding dengan kualitas yang diberikan.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Load More Reviews Button -->
        <div class="text-center mt-8">
            <button class="px-8 py-3 border-2 border-amber-500 text-amber-500 font-bold rounded-lg hover:bg-amber-50 transition">
                Lihat 240+ review lainnya
            </button>
        </div>
    </div>
</section>

<!-- Related Villas Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold mb-8">Villa Serupa yang Mungkin Anda Sukai</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Villa Card 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=500&h=300&fit=crop" alt="Villa" class="w-full h-64 object-cover">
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
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-amber-500">Rp 750K</span>
                        <a href="/villa-detail/2" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-amber-600 transition">Lihat</a>
                    </div>
                </div>
            </div>

            <!-- Villa Card 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=500&h=300&fit=crop" alt="Villa" class="w-full h-64 object-cover">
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
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-amber-500">Rp 600K</span>
                        <a href="/villa-detail/3" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-amber-600 transition">Lihat</a>
                    </div>
                </div>
            </div>

            <!-- Villa Card 3 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop" alt="Villa" class="w-full h-64 object-cover">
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
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-amber-500">Rp 1M</span>
                        <a href="/villa-detail/4" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-amber-600 transition">Lihat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Image Gallery -->
<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
    }
</script>

@endsection