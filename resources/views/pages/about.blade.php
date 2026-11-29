@extends('layouts.app')

@section('title', 'Tentang Kami - Bali Villa')

@section('content')

<!-- Header -->
<section class="mx-auto max-w-7xl px-4 pb-8 pt-16 sm:px-6 lg:px-8 lg:pt-24">
    <p class="eyebrow" data-reveal>Tentang Bali Villa</p>
    <h1 class="mt-4 max-w-4xl font-display text-5xl font-semibold leading-[1.05] tracking-tight text-palm-900 sm:text-6xl" data-reveal="mist">
        Membantu Anda menemukan villa impian di Bali sejak 2018.
    </h1>
</section>

<!-- Story -->
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2 lg:gap-20">
        <div class="relative" data-reveal="zoom">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80" alt="Villa Bali Villa" class="aspect-[4/5] w-full rounded-card object-cover shadow-lift">
            <div class="absolute -bottom-6 -right-2 rounded-card bg-clay-500 px-6 py-5 text-white shadow-lift sm:-right-6" data-reveal="zoom">
                <p class="font-display text-4xl font-semibold">2018</p>
                <p class="text-xs uppercase tracking-wider text-clay-100">Mulai berdiri</p>
            </div>
        </div>
        <div>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl" data-reveal="mist">Kisah kami dimulai dari satu pertanyaan sederhana</h2>
            <div class="mt-6 space-y-5 leading-relaxed text-palm-900/75" data-reveal>
                <p>Bali Villa didirikan pada tahun 2018 dengan visi sederhana: membuat perjalanan ke Bali menjadi lebih mudah dan menyenangkan. Kami percaya setiap wisatawan berhak mendapatkan akomodasi terbaik dengan harga yang adil.</p>
                <p>Dimulai dari sebuah startup kecil dengan hanya 10 villa, kini Bali Villa telah berkembang menjadi platform terpercaya dengan lebih dari 500 villa pilihan di seluruh Bali.</p>
                <p>Hingga hari ini, misi kami tetap sama: memberikan pengalaman terbaik dan memastikan setiap tamu mendapatkan villa impian mereka dengan layanan yang luar biasa.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl rounded-card bg-palm-900 px-8 py-14 sm:px-12" data-reveal="zoom">
        <div class="grid grid-cols-2 gap-10 text-center md:grid-cols-4">
            {{-- Angka dihitung naik saat terlihat; pembaca layar hanya membaca nilai akhirnya --}}
            @foreach([['500+', 'Villa pilihan', true], ['50K+', 'Tamu puas', true], ['95+', 'Negara asal tamu', true], ['24/7', 'Dukungan', false]] as [$num, $label, $counts])
                <div data-reveal>
                    <p class="font-display text-5xl font-semibold text-white">
                        @if($counts)
                            <span data-count aria-hidden="true">{{ $num }}</span><span class="sr-only">{{ $num }}</span>
                        @else
                            {{ $num }}
                        @endif
                    </p>
                    <p class="mt-2 text-sm text-sand-200/70">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Values -->
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <p class="eyebrow" data-reveal>Nilai kami</p>
        <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900" data-reveal="mist">Hal yang kami pegang di setiap pemesanan</h2>
    </div>
    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
        @foreach([
            ['Integritas', 'Transparansi penuh dalam setiap transaksi dan informasi yang akurat tentang setiap villa.', 'bg-palm-100 text-palm-800', 'shield'],
            ['Kepedulian', 'Kepuasan dan kenyamanan tamu adalah prioritas utama. Kami selalu siap membantu dengan sepenuh hati.', 'bg-clay-100 text-clay-600', 'hand-shake'],
            ['Inovasi', 'Kami terus berinovasi agar proses mencari dan memesan villa semakin cepat dan nyaman.', 'bg-sand-200 text-palm-800', 'idea'],
        ] as [$title, $desc, $iconClass, $icon])
            <div class="card rounded-card group p-8 transition duration-300 hover:shadow-lift motion-safe:hover:-translate-y-1" data-reveal>
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl transition duration-500 motion-safe:group-hover:-rotate-6 motion-safe:group-hover:scale-110 {{ $iconClass }}">
                    <x-icon :name="$icon" class="h-7 w-7" />
                </span>
                <h3 class="mt-6 font-display text-xl font-semibold text-palm-900">{{ $title }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-palm-900/70">{{ $desc }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Team -->
<section class="bg-sand-100 py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="eyebrow" data-reveal>Tim kami</p>
            <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900" data-reveal="mist">Orang-orang di balik Bali Villa</h2>
        </div>
        <div class="mt-12 grid grid-cols-2 gap-6 lg:grid-cols-4">
            @foreach([
                ['Budi Santoso', 'Founder & CEO', 'Entrepreneur berpengalaman dengan passion untuk pariwisata Bali.', 'manager'],
                ['Siti Nurhaliza', 'Head of Operations', 'Ahli manajemen villa dan layanan pelanggan.', 'businesswoman'],
                ['Ahmad Wijaya', 'CTO', 'Mengembangkan platform Bali Villa dari nol.', 'coding'],
                ['Maya Kusuma', 'Marketing Manager', 'Berpengalaman panjang di industri perjalanan.', 'blogger'],
            ] as [$name, $role, $bio, $avatar])
                <div class="card rounded-card group p-6 text-center transition duration-300 hover:shadow-lift motion-safe:hover:-translate-y-1" data-reveal>
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-palm-100 ring-4 ring-palm-50 transition duration-500 group-hover:ring-palm-100 motion-safe:group-hover:scale-110">
                        <x-icon :name="$avatar" class="h-12 w-12 opacity-90" />
                    </span>
                    <h3 class="mt-5 font-display text-lg font-semibold text-palm-900">{{ $name }}</h3>
                    <p class="mt-1 text-xs font-bold uppercase tracking-wider text-clay-600">{{ $role }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-palm-900/65">{{ $bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Why -->
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <p class="eyebrow" data-reveal>Keunggulan</p>
        <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900" data-reveal="mist">Mengapa memilih kami</h2>
    </div>
    <div class="mt-12 grid grid-cols-1 gap-x-12 gap-y-8 md:grid-cols-2">
        @foreach([
            ['Kurasi villa terbaik', 'Setiap villa melalui verifikasi ketat untuk memastikan kualitas dan kenyamanan.', 'medal'],
            ['Harga kompetitif', 'Harga terbaik tanpa mengorbankan kualitas layanan dan akomodasi.', 'wallet'],
            ['Booking mudah & aman', 'Proses pemesanan sederhana dengan keamanan data yang terjaga.', 'shield'],
            ['Dukungan 24/7', 'Tim kami siap membantu sebelum, saat, maupun sesudah perjalanan.', 'service'],
            ['Garansi kepuasan', 'Jika villa tidak sesuai ekspektasi, kami bantu mencari solusi terbaik.', 'badge'],
            ['Komunitas global', 'Bergabung dengan wisatawan dari berbagai negara yang mempercayai kami.', 'traveler'],
        ] as [$title, $desc, $icon])
            <div class="group flex gap-4" data-reveal>
                <span class="mt-0.5 flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-palm-100 transition duration-500 motion-safe:group-hover:-rotate-6 motion-safe:group-hover:scale-110">
                    <x-icon :name="$icon" class="h-6 w-6" />
                </span>
                <div>
                    <h3 class="font-display text-lg font-semibold text-palm-900">{{ $title }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-palm-900/70">{{ $desc }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- CTA -->
<section class="px-4 pb-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl rounded-card bg-palm-900 px-8 py-16 text-center sm:px-16" data-reveal="zoom">
        <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold leading-tight tracking-tight text-white">Siap menemukan villa impian Anda?</h2>
        <a href="{{ route('villas.index') }}" class="btn-clay mt-9">Jelajahi villa kami</a>
    </div>
</section>

@endsection
