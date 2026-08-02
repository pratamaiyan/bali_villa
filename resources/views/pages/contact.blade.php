@extends('layouts.app')

@section('title', 'Hubungi Kami - Bali Villa')

@section('content')

<!-- Page Header -->
<section class="bg-gradient-to-r from-amber-500 to-amber-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-xl text-amber-100">Tim kami siap membantu Anda 24/7</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Contact Information -->
            <div class="lg:col-span-1">
                <h2 class="text-3xl font-bold mb-8">Informasi Kontak</h2>

                <!-- Email -->
                <div class="mb-8">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <img src="{{ asset('image/email.png') }}" alt="Email" class="w-8 h-8 mt-1">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-2">Email</h3>
                            <p class="text-gray-700 mb-1">
                                <a href="mailto:info@balivilla.com" class="text-amber-500 hover:text-amber-600">
                                    info@balivilla.com
                                </a>
                            </p>
                            <p class="text-gray-600 text-sm">Untuk pertanyaan umum</p>
                            <p class="text-gray-700 mt-2 mb-1">
                                <a href="mailto:support@balivilla.com" class="text-amber-500 hover:text-amber-600">
                                    support@balivilla.com
                                </a>
                            </p>
                            <p class="text-gray-600 text-sm">Untuk technical support</p>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="mb-8">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <img src="{{ asset('image/telephone.png') }}" alt="Telephone" class="w-8 h-8 mt-1">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-2">Telepon</h3>
                            <p class="text-gray-700 mb-1">
                                <a href="tel:+62812345678" class="text-amber-500 hover:text-amber-600">
                                    +62 812-3456-7890
                                </a>
                            </p>
                            <p class="text-gray-600 text-sm">Whatsapp & Telepon (08:00 - 22:00 WIB)</p>
                            <p class="text-gray-700 mt-2 mb-1">
                                <a href="tel:+62361999888" class="text-amber-500 hover:text-amber-600">
                                    +62 361-999-888
                                </a>
                            </p>
                            <p class="text-gray-600 text-sm">Office line (09:00 - 17:00 WIB)</p>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="mb-8">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <img src="{{ asset('image/location.png') }}" alt="Location" class="w-8 h-8 mt-1">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-2">Alamat</h3>
                            <p class="text-gray-700">
                                Jalan Raya Ubud No. 123<br>
                                Ubud, Gianyar<br>
                                Bali 80571, Indonesia
                            </p>
                            <a href="#" class="text-amber-500 hover:text-amber-600 text-sm mt-2 inline-block">
                                Lihat di Google Maps →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Jam Operasional</h3>
                    <ul class="space-y-2 text-gray-700 text-sm">
                        <li class="flex justify-between">
                            <span>Senin - Jumat</span>
                            <span class="font-semibold">09:00 - 18:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Sabtu</span>
                            <span class="font-semibold">10:00 - 16:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Minggu</span>
                            <span class="font-semibold">By appointment</span>
                        </li>
                        <li class="border-t pt-2 mt-2 text-amber-500 font-semibold">
                            Emergency: Available 24/7
                        </li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="mt-8">
                    <h3 class="text-lg font-bold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                            f
                        </a>
                        <a href="#" class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                            📷
                        </a>
                        <a href="#" class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                            𝕏
                        </a>
                        <a href="#" class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                            in
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-3xl font-bold mb-6">Kirim Pesan Kepada Kami</h2>
                    <p class="text-gray-700 mb-8">
                        Isi form di bawah ini dan kami akan menghubungi Anda sesegera mungkin. Respons rata-rata kami adalah dalam 2 jam kerja.
                    </p>

                    <form class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Nama Lengkap *</label>
                            <input 
                                type="text" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" 
                                placeholder="Masukkan nama Anda"
                                required
                            >
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Email *</label>
                            <input 
                                type="email" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" 
                                placeholder="Masukkan email Anda"
                                required
                            >
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Nomor Telepon</label>
                            <input 
                                type="tel" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" 
                                placeholder="Contoh: +62 812-3456-7890"
                            >
                        </div>

                        <!-- Subject -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Subjek *</label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" required>
                                <option value="">Pilih subjek</option>
                                <option value="booking">Pertanyaan Pemesanan</option>
                                <option value="partnership">Kerjasama / Partnership</option>
                                <option value="complaint">Keluhan / Komplain</option>
                                <option value="feedback">Feedback & Saran</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="block text-sm font-semibold mb-2">Pesan *</label>
                            <textarea 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" 
                                rows="6"
                                placeholder="Tuliskan pesan Anda di sini..."
                                required
                            ></textarea>
                        </div>

                        <!-- Checkbox -->
                        <div class="flex items-start">
                            <input 
                                type="checkbox" 
                                id="agree" 
                                class="mt-1 w-4 h-4 text-amber-500 rounded focus:ring-amber-500"
                                required
                            >
                            <label for="agree" class="ml-3 text-sm text-gray-700">
                                Saya setuju dengan <a href="#" class="text-amber-500 hover:text-amber-600">kebijakan privasi</a> Bali Villa
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="w-full bg-amber-500 text-white font-bold py-3 rounded-lg hover:bg-amber-600 transition"
                        >
                            Kirim Pesan
                        </button>

                        <p class="text-xs text-gray-600 text-center">
                            Kami akan merespons pesan Anda dalam waktu 24 jam
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12">Pertanyaan yang Sering Diajukan</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- FAQ 1 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-3">Berapa lama proses booking?</h3>
                <p class="text-gray-700">
                    Proses booking sangat cepat, hanya membutuhkan 5-10 menit. Setelah membayar, Anda akan langsung menerima konfirmasi via email dan dapat check-in sesuai jadwal.
                </p>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-3">Apakah ada biaya pembatalan?</h3>
                <p class="text-gray-700">
                    Pembatalan gratis hingga 7 hari sebelum check-in. Pembatalan kurang dari 7 hari akan dikenakan biaya 50% dari total harga.
                </p>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-3">Bagaimana cara pembayaran?</h3>
                <p class="text-gray-700">
                    Kami menerima berbagai metode pembayaran termasuk transfer bank, kartu kredit, e-wallet, dan cicilan tanpa bunga.
                </p>
            </div>

            <!-- FAQ 4 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-3">Apakah villa sudah termasuk cleaning service?</h3>
                <p class="text-gray-700">
                    Ya, semua villa kami menyediakan daily cleaning service. Anda juga bisa request cleaning tambahan dengan biaya khusus.
                </p>
            </div>

            <!-- FAQ 5 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-3">Berapa jam check-in dan check-out?</h3>
                <p class="text-gray-700">
                    Standard check-in adalah pukul 14:00 dan check-out pukul 11:00. Early check-in dan late check-out tersedia dengan biaya tambahan.
                </p>
            </div>

            <!-- FAQ 6 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-3">Apakah villa bisa menerima hewan peliharaan?</h3>
                <p class="text-gray-700">
                    Kebijakan tentang hewan peliharaan berbeda untuk setiap villa. Silakan hubungi kami atau cek detail villa untuk informasi lengkapnya.
                </p>
            </div>
        </div>

        <!-- View All FAQ -->
        <div class="text-center mt-12">
            <a href="#" class="inline-block px-8 py-3 border-2 border-amber-500 text-amber-500 font-bold rounded-lg hover:bg-amber-50 transition">
                Lihat Semua FAQ
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-amber-500 to-amber-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold mb-4">Masih Ada Pertanyaan?</h2>
        <p class="text-xl mb-8 text-amber-100">Tim customer support kami yang profesional siap membantu Anda kapan saja</p>
        <div class="space-x-4">
            <a href="tel:+62812345678" class="inline-block bg-white text-amber-600 px-8 py-3 rounded-lg font-bold hover:bg-amber-50 transition">
                Hubungi via Telepon
            </a>
            <a href="mailto:info@balivilla.com" class="inline-block bg-amber-700 text-white px-8 py-3 rounded-lg font-bold hover:bg-amber-800 transition">
                Kirim Email
            </a>
        </div>
    </div>
</section>

@endsection