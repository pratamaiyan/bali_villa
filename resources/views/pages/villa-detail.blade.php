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
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-300 rounded-lg p-6 sticky top-20">
                    <!-- Price Section -->
                    <div class="mb-6 pb-6 border-b">
                        <p class="text-gray-600 text-sm mb-2">Harga per malam</p>
                        <div class="flex items-baseline space-x-2">
                            <span class="text-4xl font-bold text-amber-500">Rp 500K</span>
                            <span class="text-gray-600">/malam</span>
                        </div>
                    </div>

                    <!-- Booking Form -->
                    <form class="space-y-4">
                        <!-- Check-in Date -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Check-in</label>
                            <input type="date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" required>
                        </div>

                        <!-- Check-out Date -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Check-out</label>
                            <input type="date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" required>
                        </div>

                        <!-- Guests -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Jumlah Tamu</label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" required>
                                <option value="">Pilih jumlah tamu</option>
                                <option value="1">1 Orang</option>
                                <option value="2">2 Orang</option>
                                <option value="3">3 Orang</option>
                                <option value="4">4 Orang</option>
                                <option value="5">5 Orang</option>
                                <option value="6">6 Orang</option>
                            </select>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span>Rp 500K × 3 malam</span>
                                <span>Rp 1.500K</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Biaya layanan</span>
                                <span>Rp 75K</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pajak & biaya</span>
                                <span>Rp 75K</span>
                            </div>
                            <div class="border-t pt-2 flex justify-between font-bold">
                                <span>Total</span>
                                <span class="text-amber-500">Rp 1.650K</span>
                            </div>
                        </div>

                        <!-- Reserve Button -->
                        <button type="submit" class="w-full bg-amber-500 text-white font-bold py-3 rounded-lg hover:bg-amber-600 transition">
                            Pesan Sekarang
                        </button>

                        <!-- Additional Info -->
                        <div class="text-xs text-gray-600 text-center space-y-1">
                            <p>✓ Pembayaran aman dan terjamin</p>
                            <p>✓ Gratis pembatalan hingga 7 hari</p>
                            <p>✓ Customer support 24/7</p>
                        </div>
                    </form>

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