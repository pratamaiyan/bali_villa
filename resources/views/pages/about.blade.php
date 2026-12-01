@extends('layouts.app')

@section('title', 'Tentang Kami - Bali Villa')

@section('content')

{{-- Gaya beranda branch landing-baru: banner foto membulat, kartu angka, judul Manrope tipis-tebal, tombol kapsul --}}
@php
    // Route /about tidak mengirim data; angka di halaman ini dihitung dari villa aktif dan ulasan,
    // jadi selalu sama dengan katalog di /villas.
    $activeVillas = \App\Models\Villa::where('is_active', true);
    $villaCount = (clone $activeVillas)->count();
    $minPrice = (clone $activeVillas)->min('price_per_night');
    $reviewCount = \App\Models\Review::count();
    $reviewAverage = $reviewCount > 0 ? (float) \App\Models\Review::avg('rating') : null;

    // Kawasan dari villa aktif (Villa::areas()); hanya kawasan di Villa::AREA_INFO yang berfoto,
    // kawasan lain disebut di bawah kartu.
    $areas = \App\Models\Villa::areas();
    $areaInfo = \App\Models\Villa::AREA_INFO;
    $areaCards = array_intersect_key($areas, $areaInfo);
    $otherAreas = array_diff_key($areas, $areaInfo);

    $names = collect($areas)->pluck('name')->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();
    $areaPhrase = match (true) {
        $names->isEmpty() => 'Bali',
        $names->count() === 2 => $names->join(' dan '),
        $names->count() <= 3 => $names->join(', ', ', dan '),
        default => $names->count().' kawasan di Bali',
    };

    $u = fn (string $id, int $w, ?int $h = null) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=60".($h ? "&h={$h}" : '');

    $headline = 'Kami mengenal setiap villa yang kami tawarkan.';
    $story = 'Bali Villa lahir pada 2018 dari satu keyakinan: liburan yang tenang dimulai dari pemesanan yang tenang. Karena itu kami tidak menyembunyikan biaya, tidak mewajibkan akun, dan tidak menampilkan villa yang belum kami lihat sendiri.';

    $steps = [
        ['Pilih villa', 'Saring menurut lokasi, harga, dan rating, lalu periksa foto, fasilitas, dan ulasan di halaman tiap villa.'],
        ['Pesan tanpa akun', 'Isi nama, email, tanggal, dan jumlah tamu. Total biaya terlihat sebelum Anda memesan, dan kode pesanan langsung diberikan.'],
        ['Terima konfirmasi', 'Tim kami memeriksa pesanan Anda dan mengirim email begitu pesanan dikonfirmasi.'],
        ['Atur lewat Cek Pesanan', 'Cukup dengan email dan kode pesanan: lihat detail, batalkan bila rencana berubah, dan tulis ulasan setelah menginap.'],
    ];

    $team = [
        ['Budi Santoso', 'Founder & CEO', 'Entrepreneur berpengalaman dengan passion untuk pariwisata Bali.'],
        ['Siti Nurhaliza', 'Head of Operations', 'Ahli manajemen villa dan layanan pelanggan.'],
        ['Ahmad Wijaya', 'CTO', 'Mengembangkan platform Bali Villa dari nol.'],
        ['Maya Kusuma', 'Marketing Manager', 'Berpengalaman panjang di industri perjalanan.'],
    ];
    $initialColors = ['bg-palm-900 text-white', 'bg-clay-500 text-white', 'bg-palm-200 text-palm-900', 'bg-sand-300 text-palm-950'];

    // Harga termurah versi ringkas untuk HP: [angka, satuan], hanya bila nilainya tetap persis
    // (400.000 -> 400 rb, 1.250.000 -> 1,25 jt); selain itu null dan harga ditulis lengkap.
    $compactPrice = null;
    if ($minPrice !== null && fmod((float) $minPrice, 1000) == 0) {
        $price = (int) $minPrice;
        $compactPrice = match (true) {
            $price >= 1000000 && $price % 10000 === 0 => [rtrim(rtrim(number_format($price / 1000000, 2, ',', '.'), '0'), ','), 'jt'],
            $price < 1000000 => [(string) intdiv($price, 1000), 'rb'],
            default => null,
        };
    }

    $statCount = ($villaCount > 0 ? 1 : 0) + ($areas ? 1 : 0) + ($reviewAverage !== null ? 1 : 0) + ($minPrice !== null ? 1 : 0);
    $heading = 'text-3xl font-light tracking-tight text-palm-950 sm:text-4xl';
    $card = 'flex items-center gap-4 rounded-[20px] border border-sand-200 bg-white p-3 pr-5';
    $tile = 'flex h-20 w-20 flex-shrink-0 items-center justify-center overflow-hidden rounded-2xl sm:w-24';
    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';
    $upRight = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>';
@endphp

<!-- Pembuka: banner foto seperti beranda -->
<section class="px-4 pt-6 sm:px-6 lg:px-8">
    <div class="relative isolate mx-auto flex min-h-[30rem] max-w-7xl items-end overflow-hidden rounded-[28px] bg-palm-900 lg:min-h-[34rem]">
        <img src="{{ $u('1615880484746-a134be9a6ecf', 1600, 900) }}"
             srcset="{{ $u('1615880484746-a134be9a6ecf', 800, 900) }} 800w, {{ $u('1615880484746-a134be9a6ecf', 1600, 900) }} 1600w, {{ $u('1615880484746-a134be9a6ecf', 2000, 1100) }} 2000w"
             sizes="(min-width: 1280px) 1216px, 100vw" alt="Teras kayu sebuah villa yang menghadap hutan saat matahari terbit"
             class="absolute inset-0 -z-10 h-full w-full object-cover" fetchpriority="high" data-kenburns="soft">
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-palm-950/85 via-palm-950/35 to-palm-950/5"></div>

        <div class="w-full max-w-3xl px-6 pb-10 pt-24 sm:px-10 sm:pb-12">
            <p class="text-sm text-sand-100/85" data-intro style="--intro: 60ms">Tentang Bali Villa</p>
            <h1 class="mt-3 text-3xl font-bold uppercase leading-[1.08] tracking-tight text-white [text-wrap:balance] sm:text-5xl">
                @foreach(explode(' ', $headline) as $word)
                    <span class="hero-word" data-intro="mist" style="--intro: {{ 140 + $loop->index * 55 }}ms">{{ $word }}</span>
                @endforeach
            </h1>
            <p class="mt-5 max-w-xl leading-relaxed text-sand-100/85" data-intro style="--intro: 560ms">
                Sejak 2018 kami memilih sendiri villa privat di {{ $areaPhrase }}, lalu membuat cara memesannya sesederhana mungkin: tanpa akun, dengan total biaya yang terlihat sebelum Anda memesan.
            </p>
            <dl class="mt-7 flex flex-wrap gap-2" data-intro style="--intro: 680ms">
                <div class="flex items-center gap-1.5 rounded-full bg-white/85 px-4 py-1.5 text-xs text-palm-950 backdrop-blur">
                    <dt class="text-palm-900/60">Berdiri</dt><dd class="font-semibold">2018</dd>
                </div>
                <div class="flex items-center gap-1.5 rounded-full bg-white/85 px-4 py-1.5 text-xs text-palm-950 backdrop-blur">
                    <dt class="text-palm-900/60">Kantor</dt><dd class="font-semibold">Ubud, Bali</dd>
                </div>
            </dl>
        </div>
    </div>
</section>

@if($statCount > 0)
<!-- Angka asli dari database; pembaca layar hanya membaca nilai akhirnya -->
<section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Bali Villa dalam angka">
    <dl @class(['grid gap-4 md:grid-cols-2', 'lg:grid-cols-'.$statCount])>
        @if($villaCount > 0)
            <div class="{{ $card }}" data-reveal>
                <span class="{{ $tile }}"><img src="{{ $u('1520250497591-112f2f40a3f4', 240, 200) }}" alt="" class="h-full w-full object-cover" loading="lazy"></span>
                <div class="min-w-0">
                    <dt class="text-xs text-palm-900/55">Villa di katalog</dt>
                    <dd>
                        <span class="block text-3xl font-semibold text-palm-950"><span data-count aria-hidden="true">{{ $villaCount }}</span><span class="sr-only">{{ $villaCount }}</span></span>
                        <span class="block text-sm text-palm-900/60">siap dipesan sekarang</span>
                    </dd>
                </div>
            </div>
        @endif
        @if($areas)
            <div class="{{ $card }}" data-reveal>
                <span class="{{ $tile }}"><img src="{{ $u('1555400038-63f5ba517a47', 240, 200) }}" alt="" class="h-full w-full object-cover" loading="lazy"></span>
                <div class="min-w-0">
                    <dt class="text-xs text-palm-900/55">Kawasan</dt>
                    <dd>
                        <span class="block text-3xl font-semibold text-palm-950"><span data-count aria-hidden="true">{{ count($areas) }}</span><span class="sr-only">{{ count($areas) }}</span></span>
                        <span class="block text-sm text-palm-900/60">{{ count($areas) <= 4 ? $names->join(', ') : 'di seluruh Bali' }}</span>
                    </dd>
                </div>
            </div>
        @endif
        @if($reviewAverage !== null)
            <div class="{{ $card }}" data-reveal>
                <span class="{{ $tile }} bg-clay-50"><svg class="h-9 w-9 text-clay-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg></span>
                <div class="min-w-0">
                    <dt class="text-xs text-palm-900/55">Rating rata-rata</dt>
                    <dd>
                        <span class="block text-3xl font-semibold text-palm-950">{{ number_format($reviewAverage, 1) }}</span>
                        <span class="block text-sm text-palm-900/60">dari {{ $reviewCount }} ulasan tamu yang sudah menginap</span>
                    </dd>
                </div>
            </div>
        @endif
        @if($minPrice !== null)
            <div class="{{ $card }}" data-reveal>
                <span class="{{ $tile }} bg-sand-100"><x-icon name="wallet" class="h-8 w-8" /></span>
                <div class="min-w-0">
                    <dt class="text-xs text-palm-900/55">Harga mulai</dt>
                    <dd>
                        {{-- Di HP kolomnya sempit: harga ditulis ringkas ("400 rb") bila nilainya tetap persis --}}
                        <span class="block text-3xl font-semibold text-palm-950">
                            @if($compactPrice)
                                <span class="whitespace-nowrap sm:hidden"><span class="text-xl">Rp</span> {{ $compactPrice[0] }} <span class="text-xl">{{ $compactPrice[1] }}</span></span>
                                <span class="hidden whitespace-nowrap text-2xl sm:inline">Rp {{ number_format((float) $minPrice, 0, ',', '.') }}</span>
                            @else
                                <span class="text-2xl">Rp {{ number_format((float) $minPrice, 0, ',', '.') }}</span>
                            @endif
                        </span>
                        <span class="block text-sm text-palm-900/60">per villa per malam</span>
                    </dd>
                </div>
            </div>
        @endif
    </dl>
</section>
@endif

<!-- Kisah -->
<section class="mx-auto mt-24 max-w-4xl px-4 text-center sm:px-6 lg:px-8">
    <h2 class="{{ $heading }}" data-reveal="mist">Kisah <span class="font-semibold">kami</span></h2>
    {{-- Tiap kata menebal saat discroll (data-read, lihat layouts/_motion) --}}
    <p class="mt-8 text-2xl font-light leading-[1.45] tracking-tight text-palm-950 sm:text-3xl sm:leading-[1.45]" data-read>
        @foreach(explode(' ', $story) as $word)
            <span>{{ $word }}</span>
        @endforeach
    </p>
    <div class="mt-12 grid gap-6 text-left text-[15px] leading-relaxed text-palm-900/70 md:grid-cols-2 md:gap-10" data-reveal>
        <p>Kami memulai sebagai tim kecil dengan 10 villa. Sejak awal aturannya sama: villa baru masuk katalog setelah kami datangi dan nilai sendiri, dan informasi di halamannya harus sesuai dengan yang Anda temui saat tiba.</p>
        <p>Katalog kami terus bertambah, tetapi misinya tetap sama: memastikan setiap tamu mendapatkan villa yang tepat, dengan layanan yang hangat dari pemesanan sampai check-out.</p>
    </div>
</section>

<!-- Kawasan -->
@if($areas)
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }} text-center" data-reveal="mist">Di mana <span class="font-semibold">villa kami berada</span></h2>
    <p class="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal>Setiap kawasan punya suasananya sendiri. Pilih yang paling cocok dengan rencana Anda.</p>

    @if($areaCards)
        <div @class(['mt-12 grid grid-cols-1 gap-4', 'md:grid-cols-'.count($areaCards)])>
            @foreach($areaCards as $key => $area)
                @php [$photo, $alt, $text] = $areaInfo[$key]; @endphp
                <a href="{{ $area['url'] }}" class="group relative isolate flex min-h-[22rem] flex-col justify-end overflow-hidden rounded-[20px] bg-palm-900 p-6 text-white md:min-h-[28rem]" data-reveal>
                    <img src="{{ $u($photo, 900, 1100) }}" alt="{{ $alt }}" loading="lazy"
                         class="absolute inset-0 -z-10 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-palm-950/85 via-palm-950/25 to-transparent"></div>
                    <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/85 text-palm-950 transition group-hover:bg-white">{!! $upRight !!}</span>
                    <span class="text-sm text-sand-100/85">{{ $area['total'] }} villa</span>
                    <h3 class="mt-1 text-2xl font-semibold">{{ $area['name'] }}</h3>
                    <p class="mt-2 max-w-xs text-sm leading-relaxed text-sand-100/85">{{ $text }}</p>
                    <span class="mt-5 inline-flex w-fit items-center rounded-full bg-white/90 px-4 py-2 text-xs font-semibold text-palm-950">Lihat villa di {{ $area['name'] }}</span>
                </a>
            @endforeach
        </div>
    @endif

    @if($otherAreas)
        <p @class(['text-center text-sm text-palm-900/70', $areaCards ? 'mt-8' : 'mt-10']) data-reveal>
            {{ $areaCards ? 'Villa juga tersedia di' : 'Villa kami tersedia di' }}
            {!! collect($otherAreas)->map(fn ($area) => '<a href="'.e($area['url']).'" class="font-semibold text-palm-800 underline-offset-4 hover:text-palm-950 hover:underline">'.e($area['name']).'</a> ('.$area['total'].' villa)')->join(', ', count($otherAreas) > 2 ? ', dan ' : ' dan ') !!}.
        </p>
    @endif
</section>
@endif

<!-- Cara kerja: urutan langkah, jadi angka besar memang bermakna -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="rounded-[28px] bg-palm-950 px-6 py-14 text-sand-100 sm:px-10 lg:px-14 lg:py-16">
        <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <h2 class="max-w-md text-3xl font-light leading-tight tracking-tight text-white sm:text-4xl" data-reveal="mist">Empat langkah, <span class="font-semibold">tanpa akun dan tanpa kejutan.</span></h2>
            <a href="{{ route('booking.lookup') }}" class="inline-flex w-fit items-center rounded-full border border-white/25 px-5 py-2.5 text-xs font-semibold text-white transition hover:border-white" data-reveal="fade">Sudah memesan? Cek pesanan Anda</a>
        </div>
        <ol role="list" class="mt-12 grid gap-x-10 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($steps as [$title, $text])
                <li class="flex gap-4" data-reveal>
                    <span class="text-6xl font-extralight leading-none text-palm-300/60" aria-hidden="true">{{ $loop->iteration }}</span>
                    <div class="pt-1">
                        <h3 class="font-semibold text-white">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-sand-200/70">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<!-- Tim -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }} text-center" data-reveal="mist">Orang-orang <span class="font-semibold">di balik Bali Villa</span></h2>
    <p class="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal>Tim kecil yang bekerja dari kantor kami di Ubud.</p>
    <ul role="list" class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($team as [$name, $role, $bio])
            <li class="flex flex-col items-center rounded-[20px] border border-sand-200 bg-white p-7 text-center" data-reveal>
                <span class="flex h-16 w-16 items-center justify-center rounded-full text-lg font-semibold {{ $initialColors[$loop->index % count($initialColors)] }}" aria-hidden="true">
                    {{ collect(explode(' ', $name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->join('') }}
                </span>
                <h3 class="mt-4 font-semibold text-palm-950">{{ $name }}</h3>
                <p class="mt-1 text-xs font-medium text-clay-600">{{ $role }}</p>
                <p class="mt-3 text-sm leading-relaxed text-palm-900/70">{{ $bio }}</p>
            </li>
        @endforeach
    </ul>
</section>

<!-- Ajakan: panel kaca di atas foto, seperti banner beranda -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal>
        <img src="{{ $u('1571003123894-1f0594d2b5d9', 1600, 700) }}" alt="" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-palm-950/20"></div>
        <div class="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 class="text-2xl font-semibold text-palm-950">Siap menemukan villa impian Anda?</h2>
            <p class="mt-3 text-sm leading-relaxed text-palm-900/70">Lihat villa yang tersedia, atau tanyakan dulu kepada kami bila masih ragu.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('villas.index') }}" class="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">Jelajahi villa</a>
                <a href="{{ url('/contact') }}" class="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900">Hubungi kami</a>
            </div>
        </div>
    </div>
</section>

@endsection
