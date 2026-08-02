@extends('layouts.app')

@section('title', 'Tentang Kami - Bali Villa')

@section('content')

<!-- Page Header -->
<section class="bg-gradient-to-r from-amber-500 to-amber-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold mb-4">Tentang Bali Villa</h1>
        <p class="text-xl text-amber-100">Membantu Anda menemukan villa impian di Bali sejak 2018</p>
    </div>
</section>

<!-- Story Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <!-- Image -->
            <div>
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=500&h=400&fit=crop" alt="Bali Villa" class="rounded-lg shadow-lg">
            </div>

            <!-- Content -->
            <div>
                <h2 class="text-4xl font-bold mb-4">Kisah Kami Dimulai</h2>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Bali Villa didirikan pada tahun 2018 dengan visi sederhana: membuat perjalanan ke Bali menjadi lebih mudah dan menyenangkan. Kami percaya bahwa setiap wisatawan berhak mendapatkan akomodasi terbaik dengan harga yang terjangkau.
                </p>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Dimulai dari sebuah startup kecil dengan hanya 10 villa, kini Bali Villa telah berkembang menjadi platform terpercaya dengan lebih dari 500+ villa pilihan di seluruh Bali. Kami bangga telah melayani ribuan tamu yang puas dari berbagai negara.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Hingga hari ini, misi kami tetap sama: memberikan pengalaman terbaik dan memastikan setiap tamu mendapatkan villa impian mereka dengan layanan yang luar biasa.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gradient-to-r from-amber-500 to-amber-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            
            <div>
                <p class="text-5xl font-bold mb-2">500+</p>
                <p class="text-xl">Villa Pilihan</p>
            </div>

            <div>
                <p class="text-5xl font-bold mb-2">50K+</p>
                <p class="text-xl">Tamu Puas</p>
            </div>

            <div>
                <p class="text-5xl font-bold mb-2">95+</p>
                <p class="text-xl">Negara</p>
            </div>

            <div>
                <p class="text-5xl font-bold mb-2">24/7</p>
                <p class="text-xl">Support</p>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12">Nilai-Nilai Kami</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Value 1: Integritas -->
            <div class="text-center">
                <div class="mb-4 flex justify-center">
                    <img src="{{ asset('image/hand-shake.png') }}" alt="Integritas" class="w-16 h-16">
                </div>
                <h3 class="text-2xl font-bold mb-3">Integritas</h3>
                <p class="text-gray-700">
                    Kami berkomitmen untuk transparansi penuh dalam setiap transaksi dan memberikan informasi yang akurat tentang setiap villa.
                </p>
            </div>

            <!-- Value 2: Kepedulian -->
            <div class="text-center">
                <div class="mb-4 flex justify-center">
                    <img src="{{ asset('image/service.png') }}" alt="Kepedulian" class="w-16 h-16">
                </div>
                <h3 class="text-2xl font-bold mb-3">Kepedulian</h3>
                <p class="text-gray-700">
                    Kepuasan dan kenyamanan tamu adalah prioritas utama kami. Kami selalu siap membantu dengan sepenuh hati.
                </p>
            </div>

            <!-- Value 3: Inovasi -->
            <div class="text-center">
                <div class="mb-4 flex justify-center">
                    <img src="{{ asset('image/idea.png') }}" alt="Inovasi" class="w-16 h-16">
                </div>
                <h3 class="text-2xl font-bold mb-3">Inovasi</h3>
                <p class="text-gray-700">
                    Kami terus berinovasi untuk memberikan pengalaman terbaik dan teknologi terdepan dalam industri pariwisata.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12">Tim Kami</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <!-- Team Member 1: CEO -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                <div class="w-full h-48 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                    <img src="{{ asset('image/manager.png') }}" alt="Manager" class="w-20 h-20">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-1">Budi Santoso</h3>
                    <p class="text-amber-500 font-semibold mb-2">Founder & CEO</p>
                    <p class="text-gray-600 text-sm">Entrepreneur berpengalaman dengan passion untuk pariwisata Bali</p>
                </div>
            </div>

            <!-- Team Member 2: Head of Operations -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                <div class="w-full h-48 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                    <img src="{{ asset('image/businesswoman.png') }}" alt="Operations" class="w-20 h-20">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-1">Siti Nurhaliza</h3>
                    <p class="text-amber-500 font-semibold mb-2">Head of Operations</p>
                    <p class="text-gray-600 text-sm">Expert dalam manajemen villa dan customer service excellence</p>
                </div>
            </div>

            <!-- Team Member 3: CTO -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                <div class="w-full h-48 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                    <img src="{{ asset('image/coding.png') }}" alt="Developer" class="w-20 h-20">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-1">Ahmad Wijaya</h3>
                    <p class="text-amber-500 font-semibold mb-2">CTO</p>
                    <p class="text-gray-600 text-sm">Developer visioner yang mengembangkan platform Bali Villa</p>
                </div>
            </div>

            <!-- Team Member 4: Marketing Manager -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                <div class="w-full h-48 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                    <img src="{{ asset('image/blogger.png') }}" alt="Marketing" class="w-20 h-20">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-1">Maya Kusuma</h3>
                    <p class="text-amber-500 font-semibold mb-2">Marketing Manager</p>
                    <p class="text-gray-600 text-sm">Strategic marketer dengan track record panjang di industri travel</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12">Mengapa Memilih Kami?</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="flex space-x-4">
                <div class="flex-shrink-0">
                    <img src="{{ asset('image/accept.png') }}" alt="Check" class="w-8 h-8">
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Kurasi Villa Terbaik</h3>
                    <p class="text-gray-700">Setiap villa telah melalui verifikasi ketat untuk memastikan kualitas dan kenyamanan maksimal.</p>
                </div>
            </div>

            <div class="flex space-x-4">
                <div class="flex-shrink-0">
                    <img src="{{ asset('image/accept.png') }}" alt="Check" class="w-8 h-8">
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Harga Kompetitif</h3>
                    <p class="text-gray-700">Kami menjamin harga terbaik tanpa mengorbankan kualitas layanan dan akomodasi.</p>
                </div>
            </div>

            <div class="flex space-x-4">
                <div class="flex-shrink-0">
                    <img src="{{ asset('image/accept.png') }}" alt="Check" class="w-8 h-8">
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Booking Mudah & Aman</h3>
                    <p class="text-gray-700">Platform kami dilengkapi teknologi keamanan terkini untuk melindungi setiap transaksi Anda.</p>
                </div>
            </div>

            <div class="flex space-x-4">
                <div class="flex-shrink-0">
                    <img src="{{ asset('image/accept.png') }}" alt="Check" class="w-8 h-8">
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Customer Support 24/7</h3>
                    <p class="text-gray-700">Tim kami siap membantu Anda kapan saja, baik sebelum, saat, maupun sesudah perjalanan.</p>
                </div>
            </div>

            <div class="flex space-x-4">
                <div class="flex-shrink-0">
                    <img src="{{ asset('image/accept.png') }}" alt="Check" class="w-8 h-8">
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Garansi Uang Kembali</h3>
                    <p class="text-gray-700">Jika villa tidak sesuai ekspektasi, kami menjamin pengembalian uang 100% tanpa pertanyaan.</p>
                </div>
            </div>

            <div class="flex space-x-4">
                <div class="flex-shrink-0">
                    <img src="{{ asset('image/accept.png') }}" alt="Check" class="w-8 h-8">
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Komunitas Global</h3>
                    <p class="text-gray-700">Bergabunglah dengan jutaan wisatawan yang telah mempercayai Bali Villa untuk liburan impian mereka.</p>
                </div>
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
            Jelajahi Villa Kami
        </a>
    </div>
</section>

@endsection