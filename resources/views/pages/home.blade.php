@extends('layouts.app')

@section('title', 'Bali Villa - Temukan Villa Impian Anda di Bali')

{{-- Pita "cara memesan" di akhir halaman menempel ke footer (lihat components/footer) --}}
@section('footer-flush', '1')

@section('content')

@php
    // Route / tidak mengirim data; semua angka dan villa di halaman ini diambil dari database
    $villaCount = \App\Models\Villa::where('is_active', true)->count();
    $featured = \App\Models\Villa::where('is_active', true)->orderByDesc('rating')->orderByDesc('created_at')->take(3)->get();
    $hasRatedVilla = $featured->contains(fn ($villa) => (int) $villa->review_count > 0);

    $unsplash = fn (string $id, int $width, ?int $height = null) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=60".($height ? "&h={$height}" : '');

    // Foto pembuka yang bergantian. Ukuran potongan (w => h) mengikuti bentuk pembuka: lebih tinggi di HP,
    // lebih pipih di layar lebar.
    $slides = [
        ['1520250497591-112f2f40a3f4', 'Kolam renang villa tropis dengan gazebo beratap jerami'],
        ['1571003123894-1f0594d2b5d9', 'Gazebo bertirai di tepi kolam renang tanpa batas saat senja'],
        ['1558005530-a7958896ec60', 'Sawah berundak hijau dengan gunung di kejauhan'],
    ];
    $slideCrops = [800 => 560, 1200 => 760, 1600 => 820, 2000 => 1000];
    $slideSrcset = fn (string $id) => collect($slideCrops)->map(fn ($h, $w) => $unsplash($id, $w, $h)." {$w}w")->join(', ');

    // Kawasan berfoto (Villa::AREA_INFO) yang punya villa aktif, lalu satu ubin untuk semua villa
    $tiles = [];
    foreach (array_intersect_key(\App\Models\Villa::areas(), \App\Models\Villa::AREA_INFO) as $key => $area) {
        [$photo, $alt] = \App\Models\Villa::AREA_INFO[$key];
        $tiles[] = ['name' => $area['name'], 'total' => $area['total'], 'url' => $area['url'], 'photo' => $photo, 'alt' => $alt];
    }
    $tiles[] = ['name' => 'Semua villa', 'total' => $villaCount, 'url' => route('villas.index'), 'photo' => '1586611292717-f828b167408c', 'alt' => 'Kolam renang tanpa tepi menghadap laut'];

    $areaOf = fn (?string $location) => preg_replace('/,\s*Bali$/i', '', trim((string) $location));
    $rupiah = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $arrow = '<svg class="h-4 w-4 flex-shrink-0 transition duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5-5l5 5-5 5"/></svg>';
    $label = 'kicker';

    $facts = [
        ['Pesan tanpa akun', 'Cukup nama dan email. Kode pesanan muncul begitu Anda memesan, jadi simpan baik-baik.'],
        ['Total biaya di depan', 'Harga per malam dikali jumlah malam, dan totalnya terlihat sebelum Anda menekan tombol pesan.'],
        ['Batalkan bila rencana berubah', 'Buka Cek Pesanan dengan email dan kode pesanan, lalu batalkan sendiri.'],
    ];
@endphp

<!-- Pembuka: foto bergantian, teks rata kiri -->
<section class="relative isolate overflow-hidden bg-palm-950 lg:h-[min(44rem,calc(100svh-72px))]" data-hero-slides>
    {{-- Foto: di HP berupa blok di atas teks, di layar lebar memenuhi seluruh pembuka.
         data-parallax ada di lapisan dalam agar geserannya terpotong oleh pembungkusnya. --}}
    <div class="relative h-72 overflow-hidden sm:h-96 lg:absolute lg:inset-0 lg:h-auto">
        <div class="absolute inset-0" data-parallax>
            @foreach($slides as [$photo, $alt])
                {{-- Perpindahan foto lewat atribut data-active (bukan class) agar Tailwind CDN tidak memindai ulang halaman --}}
                <div class="absolute inset-0 opacity-0 transition-opacity duration-[1600ms] ease-out data-[active]:opacity-100 motion-reduce:transition-none"
                     data-slide @if($loop->first) data-active @endif>
                    <img src="{{ $unsplash($photo, 1600, $slideCrops[1600]) }}" srcset="{{ $slideSrcset($photo) }}" sizes="100vw" alt="{{ $alt }}"
                         class="h-full w-full object-cover"
                         @if($loop->first) fetchpriority="high" data-kenburns @else fetchpriority="low" decoding="async" @endif>
                </div>
            @endforeach
        </div>
        {{-- HP: foto memudar ke panel gelap di bawahnya. Layar lebar: gelap di sisi kiri agar teks terbaca. --}}
        <div class="absolute inset-0 bg-gradient-to-b from-palm-950/0 via-palm-950/10 to-palm-950 lg:bg-gradient-to-r lg:from-palm-950/85 lg:via-palm-950/45 lg:to-palm-950/0"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:flex lg:h-full lg:items-center lg:px-8 lg:pb-0">
        <div class="-mt-24 max-w-2xl sm:-mt-28 lg:mt-0">
            <p class="{{ $label }} text-sand-200" data-intro style="--intro: 80ms">Villa pilihan di Pulau Dewata</p>
            {{-- Tiap kata muncul dari kabut secara bergiliran --}}
            <h1 class="mt-5 font-display text-[2.75rem] font-medium leading-[1.05] text-sand-50 sm:text-6xl sm:leading-[1.04] lg:text-7xl lg:leading-[1.02]">
                @foreach(explode(' ', 'Menginap di tempat yang membuat Bali terasa seperti rumah.') as $word)
                    <span class="hero-word" data-intro="mist" style="--intro: {{ 180 + $loop->index * 50 }}ms">{{ $word }}</span>
                @endforeach
            </h1>
            <span class="mt-8 block h-px w-14 bg-sand-100/70" data-intro style="--intro: 600ms" aria-hidden="true"></span>
            <div class="mt-8" data-intro style="--intro: 680ms">
                <a href="{{ route('villas.index') }}" class="group inline-flex w-full items-center justify-center gap-3 rounded-card bg-sand-50 px-7 py-4 text-sm font-semibold text-palm-950 transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-sand-50 focus-visible:ring-offset-2 focus-visible:ring-offset-palm-950 sm:w-auto">
                    Jelajahi villa {!! $arrow !!}
                </a>
            </div>

            {{-- Penanda foto: di HP di bawah tombol, di layar lebar di tengah bawah pembuka --}}
            <div class="mt-10 lg:absolute lg:bottom-9 lg:left-1/2 lg:mt-0 lg:-translate-x-1/2">
                <div class="flex items-center gap-1" data-intro style="--intro: 820ms">
                    @foreach($slides as [$photo, $alt])
                        <button type="button" class="group flex h-8 items-center px-1" data-dot="{{ $loop->index }}"
                                aria-label="Foto {{ $loop->iteration }} dari {{ count($slides) }}: {{ $alt }}" @if($loop->first) aria-current="true" @endif>
                            <span class="block h-0.5 w-6 rounded-full bg-sand-50/40 transition-all duration-500 group-hover:bg-sand-50/70 group-aria-[current=true]:w-10 group-aria-[current=true]:bg-sand-50"></span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    // Foto pembuka berganti tiap 6,5 detik selama terlihat; titik penanda bisa diklik.
    // Tanpa pergantian otomatis bila pengunjung memilih gerakan dikurangi.
    (() => {
        const hero = document.querySelector('[data-hero-slides]');
        const slides = hero ? [...hero.querySelectorAll('[data-slide]')] : [];
        const dots = hero ? [...hero.querySelectorAll('[data-dot]')] : [];
        if (slides.length < 2) return;

        const still = window.matchMedia('(prefers-reduced-motion: reduce)');
        let index = 0, timer = null, visible = true;

        const show = (next) => {
            index = (next + slides.length) % slides.length;
            slides.forEach((slide, i) => slide.toggleAttribute('data-active', i === index));
            dots.forEach((dot, i) => i === index ? dot.setAttribute('aria-current', 'true') : dot.removeAttribute('aria-current'));
        };
        // Lewati giliran bila foto berikutnya belum selesai dimuat, agar tidak memudar ke foto kosong
        const ready = (i) => { const img = slides[i].querySelector('img'); return img.complete && img.naturalWidth > 0; };
        const start = () => {
            clearInterval(timer);
            if (still.matches) return;
            timer = setInterval(() => {
                const next = (index + 1) % slides.length;
                if (visible && !document.hidden && ready(next)) show(next);
            }, 6500);
        };

        dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
        new IntersectionObserver((entries) => { visible = entries[0].isIntersecting; }).observe(hero);
        if (still.addEventListener) still.addEventListener('change', start);
        start();
    })();
</script>

@if($villaCount > 0)
<!-- Kawasan -->
<section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8 lg:pt-16" aria-label="Pilih kawasan">
    {{-- HP: baris dengan gambar kecil, nama, dan panah. Layar lebar: deretan gambar dengan nama di bawahnya. --}}
    <ul role="list" @class(['divide-y divide-sand-200 border-y border-sand-200 md:grid md:gap-6 md:divide-y-0 md:border-0', 'md:grid-cols-'.count($tiles)])>
        @foreach($tiles as $tile)
            <li data-reveal>
                <a href="{{ $tile['url'] }}" class="group flex items-center gap-5 py-3 md:block md:py-0">
                    <span class="block aspect-[16/10] w-28 flex-shrink-0 overflow-hidden rounded-card bg-sand-200 md:w-full">
                        <img src="{{ $unsplash($tile['photo'], 700, 440) }}" alt="{{ $tile['alt'] }}" loading="lazy"
                             class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                    </span>
                    {{-- Panah: di HP di ujung kanan baris, di layar lebar tepat setelah nama --}}
                    <span class="flex min-w-0 flex-1 items-center justify-between gap-3 md:mt-4 md:block">
                        <span class="block min-w-0">
                            <span class="flex items-center gap-3 font-display text-2xl leading-tight text-palm-950 md:text-[1.75rem]">
                                {{ $tile['name'] }}
                                <span class="hidden text-palm-900/70 transition group-hover:text-palm-950 md:inline-flex">{!! $arrow !!}</span>
                            </span>
                            <span class="mt-0.5 block text-xs text-palm-900/55">{{ $tile['total'] }} villa</span>
                        </span>
                        <span class="text-palm-900/70 transition group-hover:text-palm-950 md:hidden">{!! $arrow !!}</span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</section>
@endif

<!-- Villa pilihan -->
<section class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8 lg:pt-28">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="{{ $label }} text-palm-900/55" data-reveal>Villa pilihan</p>
            <h2 class="mt-4 max-w-lg font-display text-4xl font-medium leading-[1.08] text-palm-950 sm:text-5xl sm:leading-[1.08]" data-reveal="mist">
                {{ $hasRatedVilla ? 'Villa dengan rating tertinggi dari tamu' : 'Villa terbaru di katalog kami' }}
            </h2>
        </div>
        @if($villaCount > 0)
            <a href="{{ route('villas.index') }}" class="group inline-flex flex-shrink-0 items-center gap-2.5 py-1 text-sm font-semibold text-palm-900 transition hover:text-palm-950" data-reveal="fade">
                Lihat semua {{ $villaCount }} villa {!! $arrow !!}
            </a>
        @endif
    </div>

    @if($featured->isNotEmpty())
        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:mt-12 lg:grid-cols-3">
            @foreach($featured as $villa)
                <a href="{{ route('villa.detail', $villa->id) }}" class="group block" data-reveal>
                    {{-- data-villa-photo: foto ini berpindah ke halaman detail saat transisi (layouts/_page-transition) --}}
                    <div class="aspect-[3/2] overflow-hidden rounded-card bg-sand-200" data-villa-photo="{{ $villa->id }}">
                        @if($villa->image_url)
                            <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                        @endif
                    </div>
                    <div class="mt-4 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="font-display text-2xl font-medium leading-tight text-palm-950 decoration-1 underline-offset-4 group-hover:underline">{{ $villa->name }}</h3>
                            <p class="mt-1.5 text-[13px] text-palm-900/60">
                                {{ $villa->bedrooms }} kamar tidur · {{ $areaOf($villa->location) }}
                                @if((int) $villa->review_count > 0)
                                    · <span class="whitespace-nowrap">★ {{ number_format((float) $villa->rating, 1) }}</span>
                                @endif
                            </p>
                        </div>
                        <p class="flex-shrink-0 text-right leading-tight">
                            <span class="block text-[11px] text-palm-900/55">Mulai</span>
                            <span class="font-display text-xl font-semibold text-palm-950">{{ $rupiah($villa->price_per_night) }}</span><span class="text-xs text-palm-900/55"> / malam</span>
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <p class="mt-10 max-w-xl leading-relaxed text-palm-900/70" data-reveal>
            Belum ada villa yang bisa dipesan saat ini. Ada pertanyaan soal villa tertentu?
            <a href="{{ route('contact') }}" class="font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 hover:decoration-palm-800">Hubungi kami</a>.
        </p>
    @endif
</section>

<!-- Cara memesan -->
<section class="mt-24 bg-sand-100 lg:mt-32" aria-label="Cara memesan">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-3 md:gap-8 lg:px-8 lg:py-20">
        @foreach($facts as [$title, $text])
            <div data-reveal>
                <h3 class="font-display text-2xl font-medium text-palm-950">{{ $title }}</h3>
                <p class="mt-3 max-w-xs text-[15px] leading-relaxed text-palm-900/70">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

@endsection
