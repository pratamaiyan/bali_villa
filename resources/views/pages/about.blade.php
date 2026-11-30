@extends('layouts.app')

@section('title', 'Tentang Kami - Bali Villa')

@section('content')

@php
    // Route /about tidak mengirim data; angka di halaman ini dihitung dari villa aktif dan ulasan,
    // jadi selalu sama dengan katalog di /villas.
    $activeVillas = \App\Models\Villa::where('is_active', true);
    $villaCount = (clone $activeVillas)->count();
    $minPrice = (clone $activeVillas)->min('price_per_night');
    $locationTotals = (clone $activeVillas)->whereNotNull('location')->where('location', '!=', '')
        ->groupBy('location')->selectRaw('location, count(*) as total')->pluck('total', 'location');
    $reviewCount = \App\Models\Review::count();
    $reviewAverage = $reviewCount > 0 ? (float) \App\Models\Review::avg('rating') : null;

    // Kawasan = lokasi tanpa ", Bali" ("Ubud, Bali" -> "Ubud"); lokasi yang ditulis sedikit berbeda digabung
    $areas = [];
    foreach ($locationTotals as $location => $total) {
        $location = (string) $location;
        $name = preg_replace('/,\s*Bali$/i', '', trim($location)) ?: trim($location);
        $key = mb_strtolower($name);
        $areas[$key] ??= ['name' => $name, 'locations' => [], 'total' => 0];
        $areas[$key]['locations'][] = $location;
        $areas[$key]['total'] += (int) $total;
    }
    uasort($areas, fn ($a, $b) => [$b['total'], $a['name']] <=> [$a['total'], $b['name']]);
    foreach ($areas as &$area) {
        // Satu lokasi: tautan ke filter lokasinya. Beberapa penulisan (atau ada spasi di tepinya, yang
        // dibuang oleh filter di /villas): lewat pencarian nama kawasan.
        $single = count($area['locations']) === 1 && $area['locations'][0] === trim($area['locations'][0]);
        $area['url'] = $single
            ? route('villas.index', ['lokasi' => $area['locations'][0]])
            : route('villas.index', ['search' => $area['name']]);
    }
    unset($area);

    // Foto dan ciri khas kawasan. Kawasan lain tetap disebut di bawah kartu, tanpa foto.
    $areaInfo = [
        'ubud' => ['1555400038-63f5ba517a47', 'Sawah berundak Tegallalang di utara Ubud', 'Sawah berundak, hutan, dan pusat seni Bali. Udaranya lebih sejuk daripada di pesisir.'],
        'seminyak' => ['1554445525-07d0b1819efa', 'Matahari terbenam di Pantai Seminyak', 'Pantai untuk menikmati matahari terbenam, dengan restoran dan butik di sekitarnya.'],
        'kuta' => ['1491203856790-e013e361c22d', 'Peselancar membawa papan di Pantai Kuta', 'Ombak yang ramah untuk belajar selancar, dan dekat dengan bandara.'],
    ];
    $areaCards = array_intersect_key($areas, $areaInfo);
    $otherAreas = array_diff_key($areas, $areaInfo);

    $names = collect($areas)->pluck('name')->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();
    $areaPhrase = match (true) {
        $names->isEmpty() => 'Bali',
        $names->count() === 2 => $names->join(' dan '),
        $names->count() <= 3 => $names->join(', ', ', dan '),
        default => $names->count().' kawasan di Bali',
    };

    $unsplash = fn (string $id, int $width) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=60";
    $srcset = fn (string $id, array $widths) => collect($widths)->map(fn ($w) => $unsplash($id, $w)." {$w}w")->join(', ');

    $headline = [['Kami', false], ['mengenal', false], ['setiap', true], ['villa', true], ['yang', false], ['kami', false], ['tawarkan.', false]];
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

    $statCount =($villaCount > 0 ? 1 : 0) + ($areas ? 1 : 0) + ($reviewAverage !== null ? 1 : 0) + ($minPrice !== null ? 1 : 0);
    $arrow = '<svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>';
@endphp

<!-- Pembuka -->
<section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8 lg:pt-20">
    <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-7">
            <p class="eyebrow" data-intro style="--intro: 60ms">Tentang Bali Villa</p>
            <h1 class="mt-5 font-display text-5xl font-semibold leading-[1.05] tracking-tight text-palm-950 sm:text-6xl lg:text-7xl">
                @foreach($headline as [$word, $italic])
                    <span @class(['hero-word', 'italic text-clay-600' => $italic]) data-intro="mist" style="--intro: {{ 140 + $loop->index * 55 }}ms">{{ $word }}</span>
                @endforeach
            </h1>
        </div>
        <div class="lg:col-span-5 lg:pb-2">
            <p class="text-lg leading-relaxed text-palm-900/75" data-intro style="--intro: 560ms">
                Sejak 2018 kami memilih sendiri villa privat di {{ $areaPhrase }}, lalu membuat cara memesannya sesederhana mungkin: tanpa akun, dengan total biaya yang terlihat sebelum Anda memesan.
            </p>
            <dl class="mt-8 grid grid-cols-2 gap-6 border-t border-palm-900/15 pt-6" data-intro style="--intro: 680ms">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Berdiri</dt>
                    <dd class="mt-1 font-display text-2xl font-semibold text-palm-950">2018</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Kantor</dt>
                    <dd class="mt-1 font-display text-2xl font-semibold text-palm-950">Ubud, Bali</dd>
                </div>
            </dl>
        </div>
    </div>

    <figure class="mt-12 overflow-hidden rounded-card bg-sand-200 lg:mt-16" data-intro style="--intro: 380ms">
        <img src="{{ $unsplash('1615880484746-a134be9a6ecf', 2000) }}"
             srcset="{{ $srcset('1615880484746-a134be9a6ecf', [800, 1200, 1600, 2000]) }}"
             sizes="(min-width: 1280px) 1216px, 100vw"
             alt="Teras kayu sebuah villa yang menghadap hutan saat matahari terbit"
             class="aspect-[4/3] w-full object-cover sm:aspect-[16/9] lg:aspect-[21/9]" data-kenburns="soft">
    </figure>
</section>

<!-- Kisah dan angka -->
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
    <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
        <p class="eyebrow lg:col-span-3 lg:pt-4" data-reveal>Kisah kami</p>
        <div class="lg:col-span-9">
            {{-- Tiap kata menebal saat discroll (data-read, lihat layouts/_motion) --}}
            {{-- sm:leading ditulis ulang: sm:text-4xl membawa line-height sendiri yang menimpa leading dasar --}}
            <p class="font-display text-3xl font-medium leading-[1.3] tracking-tight text-palm-950 sm:text-4xl sm:leading-[1.3] lg:text-[2.75rem]" data-read>
                @foreach(explode(' ', $story) as $word)
                    <span>{{ $word }}</span>
                @endforeach
            </p>
            <div class="mt-12 grid gap-6 leading-relaxed text-palm-900/75 md:grid-cols-2 md:gap-10" data-reveal>
                <p>Kami memulai sebagai tim kecil dengan 10 villa. Sejak awal aturannya sama: villa baru masuk katalog setelah kami datangi dan nilai sendiri, dan informasi di halamannya harus sesuai dengan yang Anda temui saat tiba.</p>
                <p>Katalog kami terus bertambah, tetapi misinya tetap sama: memastikan setiap tamu mendapatkan villa yang tepat, dengan layanan yang hangat dari pemesanan sampai check-out.</p>
            </div>
        </div>
    </div>

    @if($statCount > 0)
        {{-- Angka asli dari database; pembaca layar hanya membaca nilai akhirnya --}}
        <dl @class(['mt-20 grid grid-cols-2 gap-x-6 gap-y-10 lg:gap-x-10', 'lg:grid-cols-'.$statCount])>
            @if($villaCount > 0)
                <div class="border-t border-palm-900/15 pt-5" data-reveal>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Villa di katalog</dt>
                    <dd class="mt-3">
                        <span class="block font-display text-4xl font-semibold text-palm-950 sm:text-5xl"><span data-count aria-hidden="true">{{ $villaCount }}</span><span class="sr-only">{{ $villaCount }}</span></span>
                        <span class="mt-2 block text-sm text-palm-900/60">siap dipesan sekarang</span>
                    </dd>
                </div>
            @endif
            @if($areas)
                <div class="border-t border-palm-900/15 pt-5" data-reveal>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Kawasan</dt>
                    <dd class="mt-3">
                        <span class="block font-display text-4xl font-semibold text-palm-950 sm:text-5xl"><span data-count aria-hidden="true">{{ count($areas) }}</span><span class="sr-only">{{ count($areas) }}</span></span>
                        <span class="mt-2 block text-sm text-palm-900/60">{{ count($areas) <= 4 ? $names->join(', ') : 'di seluruh Bali' }}</span>
                    </dd>
                </div>
            @endif
            @if($reviewAverage !== null)
                <div class="border-t border-palm-900/15 pt-5" data-reveal>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Rating rata-rata</dt>
                    <dd class="mt-3">
                        <span class="flex items-center gap-2 font-display text-4xl font-semibold text-palm-950 sm:text-5xl">
                            <svg class="h-7 w-7 text-clay-500 sm:h-8 sm:w-8" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z"/></svg>
                            {{ number_format($reviewAverage, 1) }}
                        </span>
                        <span class="mt-2 block text-sm text-palm-900/60">dari {{ $reviewCount }} ulasan tamu yang sudah menginap</span>
                    </dd>
                </div>
            @endif
            @if($minPrice !== null)
                <div class="border-t border-palm-900/15 pt-5" data-reveal>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Harga mulai</dt>
                    <dd class="mt-3">
                        {{-- Di HP kolomnya sempit: harga ditulis ringkas ("400 rb") bila nilainya tetap persis.
                             Harga lengkap boleh patah setelah "Rp" bila kolomnya tidak cukup. --}}
                        <span class="block font-display text-4xl font-semibold text-palm-950 sm:text-5xl">
                            @if($compactPrice)
                                <span class="whitespace-nowrap sm:hidden"><span class="text-2xl">Rp</span> {{ $compactPrice[0] }} <span class="text-2xl">{{ $compactPrice[1] }}</span></span>
                                <span class="hidden sm:inline"><span class="text-3xl">Rp</span> {{ number_format((float) $minPrice, 0, ',', '.') }}</span>
                            @else
                                <span class="text-2xl sm:text-3xl">Rp</span> {{ number_format((float) $minPrice, 0, ',', '.') }}
                            @endif
                        </span>
                        <span class="mt-2 block text-sm text-palm-900/60">per villa per malam</span>
                    </dd>
                </div>
            @endif
        </dl>
    @endif
</section>

<!-- Kawasan -->
@if($areas)
<section class="bg-sand-100">
    <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div>
                <p class="eyebrow" data-reveal>Kawasan</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900 sm:text-5xl" data-reveal="mist">Di mana villa kami berada</h2>
            </div>
            <p class="max-w-sm text-palm-900/70 md:text-right" data-reveal>Setiap kawasan punya suasananya sendiri. Pilih yang paling cocok dengan rencana Anda.</p>
        </div>

        @if($areaCards)
            <div @class(['mt-12 grid grid-cols-1 gap-5', 'md:grid-cols-'.count($areaCards)])>
                @foreach($areaCards as $key => $area)
                    @php [$photo, $alt, $text] = $areaInfo[$key]; @endphp
                    <a href="{{ $area['url'] }}" class="group relative isolate flex aspect-square flex-col justify-end overflow-hidden rounded-card bg-palm-900 p-6 text-white sm:aspect-[16/10] md:aspect-auto md:h-[30rem] lg:p-8" data-reveal>
                        <img src="{{ $unsplash($photo, 900) }}" srcset="{{ $srcset($photo, [600, 900, 1200]) }}"
                             sizes="(min-width: 768px) {{ intdiv(100, count($areaCards)) }}vw, 100vw" alt="{{ $alt }}"
                             class="absolute inset-0 -z-10 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-palm-950/90 via-palm-950/35 to-palm-950/0"></div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sand-200">{{ $area['total'] }} villa</p>
                        <h3 class="mt-2 font-display text-4xl font-semibold">{{ $area['name'] }}</h3>
                        <p class="mt-3 max-w-xs text-sm leading-relaxed text-sand-100/85">{{ $text }}</p>
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold">Lihat villa di {{ $area['name'] }} {!! $arrow !!}</span>
                    </a>
                @endforeach
            </div>
        @endif

        @if($otherAreas)
            <p @class(['text-sm text-palm-900/70', $areaCards ? 'mt-8' : 'mt-10']) data-reveal>
                {{ $areaCards ? 'Villa juga tersedia di' : 'Villa kami tersedia di' }}
                {!! collect($otherAreas)->map(fn ($area) => '<a href="'.e($area['url']).'" class="font-semibold text-palm-800 underline-offset-4 hover:text-palm-950 hover:underline">'.e($area['name']).'</a> ('.$area['total'].' villa)')->join(', ', count($otherAreas) > 2 ? ', dan ' : ' dan ') !!}.
            </p>
        @endif
    </div>
</section>
@endif

<!-- Cara kerja -->
<section class="bg-palm-950 text-sand-100">
    <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-28">
        <div class="grid gap-14 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-4">
                <p class="eyebrow !text-clay-300" data-reveal>Cara kerja</p>
                <h2 class="mt-4 font-display text-4xl font-semibold leading-tight tracking-tight text-white sm:text-5xl" data-reveal="mist">Empat langkah, tanpa akun dan tanpa kejutan.</h2>
                <a href="{{ route('booking.lookup') }}" class="group mt-8 inline-flex items-center gap-2 py-1 text-sm font-semibold text-clay-300 transition hover:text-clay-200" data-reveal="fade">
                    Sudah memesan? Cek pesanan Anda {!! $arrow !!}
                </a>
            </div>
            <ol role="list" class="grid gap-x-10 gap-y-12 sm:grid-cols-2 lg:col-span-8">
                @foreach($steps as [$title, $text])
                    <li class="border-t border-white/15 pt-6" data-reveal>
                        <span class="font-display text-5xl font-semibold text-clay-300" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h3 class="mt-5 font-display text-xl font-semibold text-white">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-sand-200/70">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<!-- Tim -->
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
    <div class="grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <p class="eyebrow" data-reveal>Tim kami</p>
            <h2 class="mt-4 font-display text-4xl font-semibold tracking-tight text-palm-900 sm:text-5xl" data-reveal="mist">Orang-orang di balik Bali Villa</h2>
            <p class="mt-5 max-w-sm leading-relaxed text-palm-900/70" data-reveal>Tim kecil yang bekerja dari kantor kami di Ubud.</p>
        </div>
        <ul role="list" class="border-t border-palm-900/15 lg:col-span-8">
            @foreach($team as [$name, $role, $bio])
                <li class="grid grid-cols-[3.5rem_minmax(0,1fr)] gap-x-5 border-b border-palm-900/15 py-7 sm:grid-cols-[3.5rem_minmax(0,14rem)_minmax(0,1fr)] sm:gap-x-8" data-reveal>
                    <span class="flex h-14 w-14 items-center justify-center rounded-full font-display text-lg font-semibold {{ $initialColors[$loop->index % count($initialColors)] }}" aria-hidden="true">
                        {{ collect(explode(' ', $name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->join('') }}
                    </span>
                    <div class="self-center">
                        <h3 class="font-display text-xl font-semibold text-palm-950">{{ $name }}</h3>
                        <p class="mt-1 text-xs font-bold uppercase tracking-wider text-clay-600">{{ $role }}</p>
                    </div>
                    <p class="col-start-2 mt-3 text-sm leading-relaxed text-palm-900/70 sm:col-start-3 sm:mt-0 sm:self-center">{{ $bio }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<!-- Ajakan -->
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="relative isolate overflow-hidden rounded-card bg-palm-950" data-reveal="zoom">
        <img src="{{ $unsplash('1571003123894-1f0594d2b5d9', 1600) }}" srcset="{{ $srcset('1571003123894-1f0594d2b5d9', [800, 1200, 1600, 2000]) }}"
             sizes="(min-width: 1280px) 1216px, 100vw" alt=""
             class="absolute inset-0 -z-10 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-palm-950/90 via-palm-950/65 to-palm-950/10"></div>
        <div class="max-w-xl px-6 py-16 sm:px-14 sm:py-20 lg:py-24">
            <h2 class="font-display text-4xl font-semibold leading-tight tracking-tight text-white sm:text-5xl">Siap menemukan villa impian Anda?</h2>
            <p class="mt-5 leading-relaxed text-sand-100/80">Lihat villa yang tersedia, atau tanyakan dulu kepada kami bila masih ragu.</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('villas.index') }}" class="btn-clay">Jelajahi villa</a>
                <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Hubungi kami</a>
            </div>
        </div>
    </div>
</section>

@endsection
