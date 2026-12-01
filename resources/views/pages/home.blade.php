@extends('layouts.app')

@section('title', 'Bali Villa - Sewa Villa Privat di Bali')

@section('content')

{{-- Landing page versi branch landing-baru: tata letak mengikuti gambar referensi pengguna (hero dengan
     kolom cari, kartu angka, kategori bento, deretan villa, galeri, testimoni, form kontak), dengan palet
     palm/clay/sand dan data asli dari database. --}}
@php
    $activeVillas = \App\Models\Villa::where('is_active', true);
    $villaCount = (clone $activeVillas)->count();
    $areas = \App\Models\Villa::areas();
    $reviewCount = \App\Models\Review::count();
    $reviewAverage = $reviewCount > 0 ? (float) \App\Models\Review::avg('rating') : null;
    $topVillas = (clone $activeVillas)->orderByDesc('rating')->orderByDesc('review_count')->orderByDesc('created_at')->take(6)->get();
    $testimonials = \App\Models\Review::with(['user', 'booking', 'villa'])
        ->whereNotNull('comment')->where('comment', '!=', '')->latest()->take(6)->get();

    // Pilihan kolom cari: nilainya sama persis dengan filter di VillaController (nilai lain diabaikan di sana)
    $locations = (clone $activeVillas)->whereNotNull('location')->where('location', '!=', '')
        ->distinct()->orderBy('location')->pluck('location');
    $priceLabels = ['0-500' => 'Di bawah Rp 500 rb', '500-1000' => 'Rp 500 rb – 1 jt', '1000-2000' => 'Rp 1 – 2 jt', '2000+' => 'Di atas Rp 2 jt'];
    $ratingLabels = ['4' => '4 bintang ke atas', '3' => '3 bintang ke atas', '2' => '2 bintang ke atas'];

    $u = fn (string $id, int $w, ?int $h = null) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=60".($h ? "&h={$h}" : '');
    $rupiah = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $areaOf = fn (?string $location) => preg_replace('/,\s*Bali$/i', '', trim((string) $location));
    $areaNames = collect($areas)->pluck('name')->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();
    $areaPhrase = match (true) {
        $areaNames->isEmpty() => 'Bali',
        $areaNames->count() === 2 => $areaNames->join(' dan '),
        $areaNames->count() <= 3 => $areaNames->join(', ', ', dan '),
        default => $areaNames->count().' kawasan di Bali',
    };
    $waLink = 'https://wa.me/6281234567890?text='.rawurlencode('Halo Bali Villa, saya ingin bertanya tentang villa.');

    // Kategori: kawasan berfoto (Villa::AREA_INFO) yang punya villa aktif, lalu satu untuk semua villa
    $tiles = [];
    foreach (array_intersect_key($areas, \App\Models\Villa::AREA_INFO) as $key => $area) {
        [$photo, $alt] = \App\Models\Villa::AREA_INFO[$key];
        $tiles[] = ['name' => $area['name'], 'note' => $area['total'].' villa', 'url' => $area['url'], 'photo' => $photo, 'alt' => $alt];
    }
    $tiles[] = ['name' => 'Semua villa', 'note' => $villaCount.' villa di '.$areaPhrase, 'url' => route('villas.index'), 'photo' => '1520250497591-112f2f40a3f4', 'alt' => 'Kolam renang villa dengan gazebo beratap jerami'];
    // Susunan bento (tinggi-kecil-kecil-tinggi) hanya pas untuk empat ubin; selain itu berjajar biasa
    $bento = count($tiles) === 4;
    $tilePlace = ['md:row-span-2', 'md:col-start-2 md:row-start-1', 'md:col-start-2 md:row-start-2', 'md:col-start-3 md:row-span-2 md:row-start-1'];

    $reasons = [
        ['Villa yang kami kenal', 'Setiap villa di katalog sudah kami datangi sendiri, jadi foto dan keterangannya sesuai dengan yang Anda temui saat tiba.'],
        ['Pesan tanpa akun', 'Cukup nama dan email. Total biaya terlihat sebelum Anda memesan, dan kode pesanan langsung muncul.'],
        ['Bisa dibatalkan sendiri', 'Rencana berubah? Buka Cek Pesanan dengan email dan kode pesanan, lalu batalkan.'],
    ];
    $care = [
        ['Konfirmasi lewat email', 'Tim kami memeriksa setiap pesanan dan mengirim email begitu pesanan dikonfirmasi.'],
        ['Bantuan lewat WhatsApp', 'Tanyakan tanggal, kapasitas, atau jarak ke pantai di jam kantor. Tamu yang sedang menginap bisa menghubungi kami kapan saja.'],
        ['Pesanan diatur sendiri', 'Lihat status, batalkan, atau tulis ulasan lewat Cek Pesanan, cukup dengan email dan kode pesanan.'],
        ['Ulasan dari tamu yang menginap', 'Ulasan hanya bisa ditulis untuk pesanan yang sudah selesai, jadi rating di setiap villa datang dari tamu sungguhan.'],
    ];
    $gallery = [
        ['1555400038-63f5ba517a47', 'Sawah berundak Tegallalang di utara Ubud', 'Ubud'],
        ['1554445525-07d0b1819efa', 'Matahari terbenam di Pantai Seminyak', 'Seminyak'],
        ['1558005530-a7958896ec60', 'Sawah berundak hijau dengan gunung di kejauhan', null],
        ['1491203856790-e013e361c22d', 'Peselancar membawa papan di Pantai Kuta', 'Kuta'],
        ['1571003123894-1f0594d2b5d9', 'Gazebo bertirai di tepi kolam renang saat senja', null],
    ];

    // Setelah form kontak di halaman ini ditolak validasi: fokus ke kolom bermasalah yang pertama
    $subjects = \App\Models\ContactMessage::SUBJECTS;
    $firstError = collect(['name', 'email', 'subject', 'message'])->first(fn ($field) => $errors->has($field));

    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';
    $upRight = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>';
    $check = '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
    $chevron = fn (string $dir) => '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="'.($dir === 'left' ? 'M19 12H5m6 6l-6-6 6-6' : 'M5 12h14m-6-6l6 6-6 6').'"/></svg>';
    $field = 'w-full rounded-xl border border-palm-900/15 bg-white px-4 py-3 text-sm text-palm-950 placeholder-palm-900/35 transition focus:border-palm-700 focus:outline-none focus:ring-4 focus:ring-palm-500/10';
    $heading = 'text-center text-3xl font-light tracking-tight text-palm-950 sm:text-4xl';
@endphp

<!-- Pembuka: foto dengan kolom cari -->
<section class="px-4 pt-6 sm:px-6 lg:px-8">
    <div class="relative isolate mx-auto max-w-7xl overflow-hidden rounded-[28px] bg-palm-900">
        <img src="{{ $u('1586611292717-f828b167408c', 1600, 900) }}"
             srcset="{{ $u('1586611292717-f828b167408c', 800, 900) }} 800w, {{ $u('1586611292717-f828b167408c', 1200, 800) }} 1200w, {{ $u('1586611292717-f828b167408c', 1600, 900) }} 1600w, {{ $u('1586611292717-f828b167408c', 2000, 1100) }} 2000w"
             sizes="(min-width: 1280px) 1216px, 100vw" alt="Kolam renang tanpa tepi menghadap laut dengan kursi santai"
             class="absolute inset-0 -z-10 h-full w-full -scale-x-100 object-cover" fetchpriority="high">
        {{-- HP: gelap agar teks putih terbaca. Layar lebar: terang di kanan, tempat teks gelap, seperti gambar referensi. --}}
        <div class="absolute inset-0 -z-10 bg-palm-950/45 lg:bg-transparent lg:bg-gradient-to-l lg:from-sand-50/80 lg:via-sand-50/25 lg:to-sand-50/0"></div>

        <div class="grid lg:min-h-[min(38rem,calc(100svh-7rem))] lg:grid-cols-2">
            <div class="hidden lg:block" aria-hidden="true"></div>
            <div class="flex flex-col justify-center px-6 pb-8 pt-14 sm:px-10 lg:pb-36 lg:pr-14 lg:pt-16">
                <p class="text-sm text-sand-100/90 lg:text-palm-900/60" data-intro style="--intro: 80ms">Villa privat pilihan di Pulau Dewata</p>
                <h1 class="mt-3 text-4xl font-bold uppercase leading-[1.05] tracking-tight text-white [text-wrap:balance] sm:text-5xl lg:text-palm-950" data-intro="mist" style="--intro: 160ms">Sewa villa privat di Bali</h1>
                <p class="mt-5 max-w-md leading-relaxed text-sand-100/90 lg:text-palm-900/70" data-intro style="--intro: 300ms">
                    Pilih menurut kawasan, harga, dan rating, lalu pesan tanpa akun. Total biaya terlihat sebelum Anda memesan.
                </p>
            </div>
        </div>

        {{-- Kolom cari: mengirim ke /villas dengan nama filter yang sama (lokasi, harga, rating) --}}
        <form id="cari-villa" method="GET" action="{{ route('villas.index') }}" role="search"
              class="relative mx-4 mb-4 grid gap-1 rounded-2xl bg-white/90 p-2 shadow-soft backdrop-blur sm:mx-6 sm:mb-6 lg:absolute lg:bottom-8 lg:left-8 lg:right-[40%] lg:mx-0 lg:mb-0 lg:grid-cols-[1fr_1fr_1fr_auto] lg:items-center lg:rounded-full lg:pl-4"
              data-intro style="--intro: 420ms">
            @foreach([
                ['h-lokasi', 'lokasi', 'Lokasi', 'Semua lokasi', $locations->mapWithKeys(fn ($location) => [$location => $areaOf($location)])->all()],
                ['h-harga', 'harga', 'Harga per malam', 'Semua harga', $priceLabels],
                ['h-rating', 'rating', 'Rating', 'Semua rating', $ratingLabels],
            ] as [$id, $name, $label, $placeholder, $options])
                <div @class(['rounded-xl px-3 py-2 lg:rounded-none lg:py-1', 'lg:border-l lg:border-palm-900/10' => ! $loop->first])>
                    <label for="{{ $id }}" class="block text-xs font-semibold text-palm-950">{{ $label }}</label>
                    <select id="{{ $id }}" name="{{ $name }}" class="-ml-1 mt-0.5 w-full cursor-pointer appearance-none bg-transparent px-1 text-sm text-palm-900/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500">
                        <option value="">{{ $placeholder }}</option>
                        @foreach($options as $value => $text)
                            <option value="{{ $value }}">{{ $text }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <button type="submit" class="mt-1 inline-flex items-center justify-center gap-2 rounded-xl bg-palm-950 px-7 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 lg:mt-0 lg:rounded-full">Cari villa</button>
        </form>
    </div>
</section>

@if($villaCount > 0)
<!-- Angka asli dari database -->
<section class="mx-auto mt-6 grid max-w-7xl gap-4 px-4 sm:px-6 md:grid-cols-3 lg:px-8" aria-label="Bali Villa dalam angka">
    <div class="flex items-center gap-5 rounded-[20px] border border-sand-200 bg-white p-3 pr-6" data-reveal>
        <img src="{{ $u('1520250497591-112f2f40a3f4', 240, 200) }}" alt="" class="h-20 w-24 flex-shrink-0 rounded-2xl object-cover" loading="lazy">
        <div>
            <p class="text-xs text-palm-900/55">Villa aktif</p>
            <p class="text-3xl font-semibold text-palm-950">{{ $villaCount }}</p>
            <p class="text-sm text-palm-900/60">siap dipesan sekarang</p>
        </div>
    </div>
    <div class="flex items-center gap-5 rounded-[20px] border border-sand-200 bg-white p-3 pr-6" data-reveal>
        <img src="{{ $u('1555400038-63f5ba517a47', 240, 200) }}" alt="" class="h-20 w-24 flex-shrink-0 rounded-2xl object-cover" loading="lazy">
        <div>
            <p class="text-xs text-palm-900/55">Kawasan</p>
            <p class="text-3xl font-semibold text-palm-950">{{ count($areas) }}</p>
            <p class="text-sm text-palm-900/60">{{ count($areas) <= 3 ? $areaNames->join(', ') : 'di seluruh Bali' }}</p>
        </div>
    </div>
    @if($reviewAverage !== null)
        <div class="flex items-center gap-5 rounded-[20px] border border-sand-200 bg-white p-3 pr-6" data-reveal>
            <span class="flex h-20 w-24 flex-shrink-0 items-center justify-center rounded-2xl bg-clay-50">
                <svg class="h-9 w-9 text-clay-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
            </span>
            <div>
                <p class="text-xs text-palm-900/55">Rating rata-rata</p>
                <p class="text-3xl font-semibold text-palm-950">{{ number_format($reviewAverage, 1) }}</p>
                <p class="text-sm text-palm-900/60">dari {{ $reviewCount }} ulasan tamu</p>
            </div>
        </div>
    @endif
</section>
@endif

<!-- Alasan memilih -->
<section class="relative isolate mx-auto mt-24 max-w-7xl overflow-hidden px-4 py-10 sm:px-6 lg:px-8">
    <img src="{{ $u('1615880484746-a134be9a6ecf', 1600, 900) }}" alt="" aria-hidden="true" loading="lazy"
         class="absolute inset-0 -z-10 h-full w-full object-cover opacity-[0.09] grayscale [mask-image:radial-gradient(ellipse_at_center,black_35%,transparent_72%)]">
    <h2 class="{{ $heading }}" data-reveal="mist">Kenapa memilih <span class="font-semibold">Bali Villa?</span></h2>
    <div class="mt-14 grid gap-10 md:grid-cols-2 md:gap-x-16 md:gap-y-12">
        @foreach($reasons as [$title, $text])
            <div @class(['flex gap-5', 'md:col-span-2 md:mx-auto md:w-1/2' => $loop->last, 'md:mt-16' => $loop->iteration === 2]) data-reveal>
                <span class="text-7xl font-extralight leading-none text-palm-900/25" aria-hidden="true">{{ $loop->iteration }}</span>
                <div class="pt-2">
                    <h3 class="font-semibold text-palm-950">{{ $title }}</h3>
                    <p class="mt-2 max-w-xs text-sm leading-relaxed text-palm-900/70">{{ $text }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

@if($villaCount > 0)
<!-- Kategori: kawasan -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }}" data-reveal="mist">Kawasan <span class="font-semibold">villa kami</span></h2>
    <div @class([
        'mt-12 grid gap-4',
        'md:h-[32rem] md:grid-cols-3 md:grid-rows-2' => $bento,
        'md:grid-cols-'.count($tiles) => ! $bento,
    ])>
        @foreach($tiles as $tile)
            <a href="{{ $tile['url'] }}" @class(['group relative isolate flex min-h-[15rem] flex-col justify-end overflow-hidden rounded-[20px] bg-palm-900 p-6 text-white', $bento ? $tilePlace[$loop->index] : 'md:min-h-[20rem]']) data-reveal>
                <img src="{{ $u($tile['photo'], 900, 900) }}" alt="{{ $tile['alt'] }}" loading="lazy"
                     class="absolute inset-0 -z-10 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-palm-950/75 via-palm-950/10 to-transparent"></div>
                <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/85 text-palm-950 transition group-hover:bg-white">{!! $upRight !!}</span>
                <span class="text-2xl font-semibold">{{ $tile['name'] }}</span>
                <span class="mt-1 text-sm text-sand-100/85">{{ $tile['note'] }}</span>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- Ajakan -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal>
        <img src="{{ $u('1571003123894-1f0594d2b5d9', 1600, 700) }}" alt="" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-palm-950/20"></div>
        <div class="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 class="text-2xl font-semibold text-palm-950">Masih menimbang?</h2>
            <p class="mt-3 text-sm leading-relaxed text-palm-900/70">Tanyakan dulu soal tanggal, kapasitas, atau jarak ke pantai. Tim kami di Ubud membalas lewat WhatsApp.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('villas.index') }}" class="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900">Lihat villa</a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">Chat WhatsApp</a>
            </div>
        </div>
    </div>
</section>

@if($topVillas->isNotEmpty())
<!-- Villa pilihan: deretan kartu yang bisa digeser -->
<section class="mt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="{{ $heading }}" data-reveal="mist">Villa <span class="font-semibold">pilihan</span></h2>
        {{-- relative: teks sr-only (position: absolute) di kartu yang tergeser tidak lolos keluar deretan dan melebarkan halaman --}}
        <div class="relative -mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-px-4 px-4 pb-4 motion-safe:scroll-smooth [scrollbar-width:none] sm:-mx-6 sm:scroll-px-6 sm:px-6 lg:-mx-8 lg:scroll-px-8 lg:px-8 [&::-webkit-scrollbar]:hidden [&>:first-child]:ml-auto [&>:last-child]:mr-auto"
             data-carousel="villa" aria-label="Villa pilihan" tabindex="0">
            @foreach($topVillas as $villa)
                <article class="w-[18.5rem] flex-shrink-0 snap-start rounded-[20px] border border-sand-200 bg-white p-3 sm:w-[22rem]">
                    {{-- data-villa-photo: foto ini berpindah ke halaman detail saat transisi (layouts/_page-transition) --}}
                    <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-sand-200" data-villa-photo="{{ $villa->id }}">
                        @if($villa->image_url)
                            <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" loading="lazy" class="h-full w-full object-cover">
                        @endif
                        @if($villa->review_count > 0)
                            <span class="absolute left-3 top-3 rounded-full bg-palm-950/80 px-3 py-1 text-xs font-semibold text-white backdrop-blur">Rating {{ number_format((float) $villa->rating, 1) }}</span>
                        @endif
                    </div>
                    <div class="px-2 pb-2 pt-4">
                        @if($villa->review_count > 0)
                            <div class="flex gap-0.5" aria-label="Rating {{ number_format((float) $villa->rating, 1) }} dari 5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="h-3.5 w-3.5 {{ $i <= round((float) $villa->rating) ? 'text-clay-500' : 'text-sand-300' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
                                @endfor
                            </div>
                        @else
                            <p class="text-xs text-palm-900/50">Belum ada ulasan</p>
                        @endif
                        <h3 class="mt-2 truncate text-base font-semibold uppercase tracking-wide text-palm-950">{{ $villa->name }}</h3>
                        <p class="mt-1 text-xs text-palm-900/55">{{ $areaOf($villa->location) }} · {{ $villa->bedrooms }} kamar tidur · {{ $villa->capacity }} tamu</p>
                        <div class="mt-4 flex items-center justify-between gap-3 border-t border-sand-200 pt-4">
                            <p class="text-xs text-palm-900/55">
                                Mulai
                                <span class="block text-base font-semibold text-palm-950">{{ $rupiah($villa->price_per_night) }}<span class="text-xs font-normal text-palm-900/55"> / malam</span></span>
                            </p>
                            <a href="{{ route('villa.detail', $villa->id) }}" class="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">
                                Lihat villa<span class="sr-only"> {{ $villa->name }}</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        @if($topVillas->count() > 1)
            <div class="mt-6 flex justify-center gap-3">
                <button type="button" data-carousel-prev="villa" class="flex h-10 w-10 items-center justify-center rounded-full border border-palm-900/20 text-palm-950 transition hover:border-palm-900 disabled:pointer-events-none disabled:opacity-35" aria-label="Villa sebelumnya">{!! $chevron('left') !!}</button>
                <button type="button" data-carousel-next="villa" class="flex h-10 w-10 items-center justify-center rounded-full bg-palm-950 text-sand-50 transition hover:bg-black disabled:pointer-events-none disabled:opacity-35" aria-label="Villa berikutnya">{!! $chevron('right') !!}</button>
            </div>
        @endif
    </div>
</section>
@endif

<!-- Kami urus perjalanan Anda -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }}" data-reveal="mist">Kami <span class="font-semibold">urus perjalanan Anda</span></h2>
    <div class="mt-12 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <div class="overflow-hidden rounded-[28px] bg-sand-200" data-reveal>
            <img src="{{ $u('1615880484746-a134be9a6ecf', 1200, 900) }}" alt="Teras kayu villa yang menghadap hutan saat matahari terbit" loading="lazy" class="aspect-[4/3] w-full object-cover">
        </div>
        <ul role="list" class="space-y-7">
            @foreach($care as [$title, $text])
                <li class="flex gap-4" data-reveal>
                    <span class="mt-0.5 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full border border-palm-900/25 text-palm-800">{!! $check !!}</span>
                    <p class="text-[15px] leading-relaxed text-palm-900/70"><span class="block font-semibold text-palm-950">{{ $title }}</span>{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<!-- Tentang kami -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal>
        <img src="{{ $u('1531662439848-a7ed93c51468', 1600, 700) }}" alt="" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-palm-950/15"></div>
        <div class="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 class="text-2xl font-semibold text-palm-950">Tentang kami</h2>
            <p class="mt-3 text-sm leading-relaxed text-palm-900/70">Sejak 2018 kami memilih sendiri villa privat di {{ $areaPhrase }}, dan membuat cara memesannya sesederhana mungkin.</p>
            <a href="{{ route('about') }}" class="mt-6 inline-flex items-center rounded-full bg-palm-950 px-6 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">Baca selengkapnya</a>
        </div>
    </div>
</section>

<!-- Galeri -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }}" data-reveal="mist">Galeri <span class="font-semibold">Bali</span></h2>
    {{-- Layar lebar: satu foto tinggi di kiri, empat foto di kanan; foto terakhir membawa tautan ke semua villa --}}
    <div class="mt-12 grid grid-cols-2 gap-4 md:h-[30rem] md:grid-cols-4 md:grid-rows-2">
        @foreach($gallery as [$photo, $alt, $caption])
            @php
                $place = ['col-span-2 aspect-[16/10] md:col-span-1 md:row-span-2 md:aspect-auto', 'aspect-square md:aspect-auto', 'aspect-square md:col-span-2 md:aspect-auto', 'aspect-square md:aspect-auto', 'aspect-square md:col-span-2 md:aspect-auto'][$loop->index];
            @endphp
            <figure class="relative isolate overflow-hidden rounded-[20px] bg-sand-200 {{ $place }}" data-reveal>
                <img src="{{ $u($photo, 900, 700) }}" alt="{{ $alt }}" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover">
                @if($loop->last)
                    <div class="absolute inset-0 -z-10 bg-palm-950/35"></div>
                    <a href="{{ route('villas.index') }}" class="flex h-full flex-col items-center justify-center p-4 text-center text-white">
                        <span class="text-lg font-semibold uppercase tracking-wide sm:text-xl">Lihat semua villa</span>
                        <span class="mt-3 rounded-full bg-white/90 px-5 py-2 text-xs font-semibold text-palm-950">{{ $villaCount }} villa</span>
                    </a>
                @elseif($caption)
                    <figcaption class="absolute bottom-3 left-3 rounded-full bg-white/85 px-3 py-1 text-xs font-semibold text-palm-950">{{ $caption }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>
</section>

@if($testimonials->isNotEmpty())
<!-- Kata tamu: ulasan asli -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }}" data-reveal="mist">Kata <span class="font-semibold">tamu kami</span></h2>
    <p class="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal>Ulasan dari tamu yang sudah menginap di villa kami.</p>
    <div class="relative -mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-px-4 px-4 pb-4 motion-safe:scroll-smooth [scrollbar-width:none] sm:-mx-6 sm:scroll-px-6 sm:px-6 lg:-mx-8 lg:scroll-px-8 lg:px-8 [&::-webkit-scrollbar]:hidden [&>:first-child]:ml-auto [&>:last-child]:mr-auto"
         data-carousel="ulasan" aria-label="Ulasan tamu" tabindex="0">
        @foreach($testimonials as $review)
            @php $reviewer = $review->user?->name ?? $review->booking?->name ?? 'Tamu'; @endphp
            <figure class="flex w-[18rem] flex-shrink-0 snap-center flex-col items-center rounded-[20px] border border-sand-200 bg-white p-7 text-center sm:w-[22rem]">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-palm-100 text-base font-semibold text-palm-800" aria-hidden="true">{{ strtoupper(mb_substr($reviewer, 0, 1)) }}</span>
                <figcaption class="mt-3">
                    <span class="block text-sm font-semibold text-palm-950">{{ $reviewer }}</span>
                    @if($review->villa)
                        <span class="block text-xs text-palm-900/55">{{ $review->villa->name }}</span>
                    @endif
                </figcaption>
                <blockquote class="mt-4 line-clamp-5 flex-1 text-sm leading-relaxed text-palm-900/75">“{{ $review->comment }}”</blockquote>
                <div class="mt-5 flex gap-0.5" aria-label="Rating {{ $review->rating }} dari 5">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-clay-500' : 'text-sand-300' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
                    @endfor
                </div>
            </figure>
        @endforeach
    </div>
    @if($testimonials->count() > 1)
        <div class="mt-6 flex justify-center gap-3">
            <button type="button" data-carousel-prev="ulasan" class="flex h-10 w-10 items-center justify-center rounded-full border border-palm-900/20 text-palm-950 transition hover:border-palm-900 disabled:pointer-events-none disabled:opacity-35" aria-label="Ulasan sebelumnya">{!! $chevron('left') !!}</button>
            <button type="button" data-carousel-next="ulasan" class="flex h-10 w-10 items-center justify-center rounded-full bg-palm-950 text-sand-50 transition hover:bg-black disabled:pointer-events-none disabled:opacity-35" aria-label="Ulasan berikutnya">{!! $chevron('right') !!}</button>
        </div>
    @endif
</section>
@endif

<!-- Hubungi kami -->
<section id="hubungi" class="mx-auto mt-24 max-w-7xl scroll-mt-24 px-4 sm:px-6 lg:px-8">
    <div class="grid overflow-hidden rounded-[28px] bg-sand-100 lg:grid-cols-2">
        <div class="p-6 sm:p-10 lg:p-14">
            <h2 class="text-3xl font-semibold tracking-tight text-palm-950">Hubungi kami</h2>
            <p class="mt-3 max-w-md text-sm leading-relaxed text-palm-900/70">Ada pertanyaan sebelum memesan? Tulis di sini, kami balas lewat email dalam satu hari kerja.</p>

            {{-- Dikirim ke ContactController::store seperti form di halaman Kontak; setelah tersimpan,
                 tamu diarahkan ke halaman Kontak yang menampilkan konfirmasinya --}}
            <form method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-5" x-data="{ busy: false }" @submit="busy = true" @pageshow.window="busy = false">
                @csrf
                <div>
                    <label for="k-name" class="mb-1.5 block text-xs font-semibold text-palm-950">Nama <span class="text-clay-600" aria-hidden="true">*</span></label>
                    <input id="k-name" name="name" type="text" maxlength="100" autocomplete="name" value="{{ old('name') }}" required placeholder="Nama lengkap"
                           @if($firstError === 'name') autofocus @endif class="{{ $field }} @error('name') !border-red-400 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="k-email" class="mb-1.5 block text-xs font-semibold text-palm-950">Email <span class="text-clay-600" aria-hidden="true">*</span></label>
                    <input id="k-email" name="email" type="email" maxlength="150" autocomplete="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                           @if($firstError === 'email') autofocus @endif class="{{ $field }} @error('email') !border-red-400 @enderror">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="k-subject" class="mb-1.5 block text-xs font-semibold text-palm-950">Topik <span class="text-clay-600" aria-hidden="true">*</span></label>
                    <select id="k-subject" name="subject" required @if($firstError === 'subject') autofocus @endif class="{{ $field }} @error('subject') !border-red-400 @enderror">
                        <option value="">Pilih topik</option>
                        @foreach($subjects as $key => $label)
                            <option value="{{ $key }}" @selected(old('subject') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="k-message" class="mb-1.5 block text-xs font-semibold text-palm-950">Pesan <span class="text-clay-600" aria-hidden="true">*</span></label>
                    <textarea id="k-message" name="message" rows="5" minlength="10" maxlength="3000" required placeholder="Tulis pertanyaan Anda"
                              @if($firstError === 'message') autofocus @endif class="{{ $field }} @error('message') !border-red-400 @enderror">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="submit" :disabled="busy" class="inline-flex items-center justify-center rounded-full bg-palm-950 px-8 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-black disabled:opacity-60">
                    <span x-text="busy ? 'Mengirim...' : 'Kirim pesan'">Kirim pesan</span>
                </button>
            </form>
        </div>
        <div class="relative min-h-[16rem] lg:min-h-full">
            <img src="{{ $u('1583037189850-1921ae7c6c22', 1000, 1200) }}" alt="Kolam renang di antara pohon kelapa" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
        </div>
    </div>
</section>

<script>
    // Kolom cari yang kosong tidak ikut dikirim, agar URL /villas tetap rapi
    document.getElementById('cari-villa')?.addEventListener('formdata', function (e) {
        for (const [key, value] of [...e.formData.entries()]) {
            if (value === '') e.formData.delete(key);
        }
    });

    // Deretan kartu yang bisa digeser: tombol panah menggeser satu kartu dan mati di ujung deretan
    document.querySelectorAll('[data-carousel]').forEach(function (track) {
        const name = track.dataset.carousel;
        const prev = document.querySelector('[data-carousel-prev="' + name + '"]');
        const next = document.querySelector('[data-carousel-next="' + name + '"]');
        if (!prev || !next) return;
        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const step = () => { const card = track.firstElementChild; return card ? card.getBoundingClientRect().width + 20 : track.clientWidth; };
        const update = () => {
            prev.disabled = track.scrollLeft <= 4;
            next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        };
        prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: still ? 'auto' : 'smooth' }));
        next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: still ? 'auto' : 'smooth' }));
        let queued = false;
        track.addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(() => { queued = false; update(); }); } }, { passive: true });
        window.addEventListener('resize', update);
        update();
    });
</script>

@endsection
