@extends('layouts.app')

@section('title', 'Semua Villa - Bali Villa')

@section('content')

@php
    // "Ubud, Bali" -> "Ubud". Bila dua lokasi berbeda jadi sama setelah dipendekkan, tampilkan lengkap.
    $area = fn (string $location) => preg_replace('/,\s*Bali$/i', '', trim($location)) ?: $location;
    $areaUses = $locations->countBy($area);
    $locationLabel = fn (string $location) => ($areaUses[$area($location)] ?? 0) > 1 ? $location : $area($location);

    // URL daftar villa dengan filter sekarang plus perubahan; nilai kosong dibuang agar URL rapi
    $urlWith = fn (array $changes = []) => route('villas.index', array_filter(
        array_merge($filters, $changes),
        fn ($value) => $value !== '' && $value !== null,
    ));

    $priceLabels = [
        '0-500' => '< Rp 500 rb',
        '500-1000' => 'Rp 500 rb - 1 jt',
        '1000-2000' => 'Rp 1 - 2 jt',
        '2000+' => 'Rp 2 jt+',
    ];
    $ratingLabels = ['4' => '4+ bintang', '3' => '3+ bintang', '2' => '2+ bintang'];
    $sortLabels = ['' => 'Terbaru', 'price_asc' => 'Termurah', 'price_desc' => 'Termahal', 'rating' => 'Rating tertinggi'];

    // Isi panel filter (tombol ikon): [nama kolom, judul, pilihan]
    $panelGroups = [
        ['harga', 'Harga per malam', ['' => 'Semua harga'] + $priceLabels],
        ['rating', 'Rating', ['' => 'Semua rating'] + $ratingLabels],
        ['urutkan', 'Urutkan', $sortLabels],
    ];
    $panelActive = collect(['harga', 'rating', 'urutkan'])->filter(fn ($key) => $filters[$key] !== '')->count();

    // Filter aktif, masing-masing bisa dihapus sendiri. Urutan bukan filter, jadi tidak ikut.
    $chips = array_filter([
        'search' => $filters['search'] !== '' ? '“'.$filters['search'].'”' : null,
        'lokasi' => $filters['lokasi'] !== '' ? $locationLabel($filters['lokasi']) : null,
        'harga' => $priceLabels[$filters['harga']] ?? null,
        'rating' => $ratingLabels[$filters['rating']] ?? null,
    ]);

    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';
@endphp

<!-- Judul -->
<section class="border-b border-sand-200">
    <div class="mx-auto max-w-7xl px-4 pb-10 pt-12 sm:px-6 lg:px-8 lg:pb-12 lg:pt-16">
        <h1 class="font-display text-5xl font-semibold tracking-tight text-palm-950 sm:text-6xl" data-reveal>Semua villa</h1>
    </div>
</section>

{{-- dirty: ada pilihan yang berubah tapi belum diterapkan; tombol Cari berganti warna sebagai tanda --}}
<div x-data="{ dirty: false }" @change="dirty = true">

    <!-- Lokasi, pencarian, dan tombol filter (harga, rating, urutan) dalam satu baris; di HP kolom cari
         di baris sendiri. Menempel di bawah navbar hanya bila layar cukup lebar dan tinggi
         (HP mendatar tidak kehilangan separuh layarnya). -->
    <div class="z-30 border-b border-sand-200 bg-sand-50 md:[@media(min-height:640px)]:sticky md:[@media(min-height:640px)]:top-[72px]" data-filter-bar>
        <form id="villa-filter" method="GET" action="{{ route('villas.index') }}" role="search"
              class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-4 sm:flex-nowrap sm:px-6 lg:px-8">

            {{-- Angka = jumlah villa yang cocok dengan pencarian, harga, dan rating yang sedang dipilih --}}
            <label for="f-lokasi" class="sr-only">Lokasi</label>
            <select id="f-lokasi" name="lokasi" class="field h-12 min-w-0 flex-1 sm:w-auto sm:flex-none">
                <option value="">Semua lokasi ({{ $locationCounts->sum() }})</option>
                @foreach($locationCounts as $location => $count)
                    <option value="{{ $location }}" @selected($filters['lokasi'] === (string) $location)>{{ $locationLabel((string) $location) }} ({{ $count }})</option>
                @endforeach
                @if($filters['lokasi'] !== '' && ! $locationCounts->keys()->map(fn ($key) => (string) $key)->contains($filters['lokasi']))
                    {{-- Lokasi dari tautan lama yang sudah tidak punya villa aktif --}}
                    <option value="{{ $filters['lokasi'] }}" selected>{{ $area($filters['lokasi']) }} (0)</option>
                @endif
            </select>

            {{-- Tombol Cari mengirim semua pilihan di bar ini, termasuk isi panel filter. Sengaja tanpa
                 position: absolute, karena btn-solid punya efek hover/tekan berbasis transform. h-12 juga dipakai
                 dropdown lokasi dan tombol filter: tinggi bawaan <select> berbeda di tiap browser. --}}
            <div class="order-first flex h-12 basis-full items-center gap-2 rounded-xl border border-sand-200 bg-white p-1 pl-4 transition focus-within:border-palm-500 focus-within:ring-4 focus-within:ring-palm-500/15 sm:order-none sm:min-w-0 sm:flex-1 sm:basis-auto">
                <x-icon name="find" class="h-5 w-5 flex-shrink-0 !opacity-40" />
                <label for="f-search" class="sr-only">Cari villa</label>
                <input id="f-search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Cari villa atau lokasi..." autocomplete="off"
                       class="min-w-0 flex-1 bg-transparent px-1 py-2 text-sm text-palm-950 placeholder-palm-900/40 focus:outline-none">
                <button type="submit" :data-dirty="dirty"
                        class="btn-solid flex-shrink-0 !rounded-lg !px-5 !py-2 !shadow-none hover:!translate-y-0 data-[dirty]:bg-clay-500 data-[dirty]:hover:bg-clay-600">Cari</button>
                <span class="sr-only" aria-live="polite" x-text="dirty ? 'Pilihan berubah. Tekan Cari untuk menerapkan.' : ''"></span>
            </div>

            {{-- Harga, rating, dan urutan dalam satu panel yang dibuka lewat tombol ikon (ikon: Flaticon, lihat CLAUDE.md).
                 Angka merah di tombol = berapa dari ketiganya yang sedang tidak memakai pilihan bawaan. --}}
            <div class="relative flex-shrink-0" x-data="{ open: false }" @click.outside="open = false"
                 @keydown.escape="if (open) { open = false; $refs.toggle.focus() }">
                <button type="button" x-ref="toggle" @click="open = !open" :aria-expanded="open" aria-expanded="false" aria-controls="panel-filter"
                        class="relative flex h-12 w-12 items-center justify-center rounded-xl border bg-white transition hover:border-palm-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-palm-500/15 aria-expanded:border-palm-800 {{ $panelActive ? 'border-palm-800' : 'border-sand-200' }}">
                    <x-icon name="filter" class="h-5 w-5" />
                    <span class="sr-only">Filter harga, rating, dan urutan{{ $panelActive ? " ({$panelActive} aktif)" : '' }}</span>
                    @if($panelActive)
                        <span class="absolute -right-1.5 -top-1.5 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-clay-500 px-1 text-[11px] font-bold leading-none text-white" aria-hidden="true">{{ $panelActive }}</span>
                    @endif
                </button>

                {{-- Saat bar menempel, tinggi panel dibatasi sisa layar (11rem = navbar + bar + jarak); bila kurang,
                     hanya pilihan yang di-scroll dan tombol di bawahnya tetap terlihat --}}
                <div id="panel-filter" x-show="open" x-cloak x-transition.origin.top.right role="group" aria-label="Filter harga, rating, dan urutan"
                     class="absolute right-0 top-full z-40 mt-2 flex w-[min(22rem,calc(100vw-2rem))] flex-col rounded-card border border-sand-200 bg-white shadow-lift md:[@media(min-height:640px)]:max-h-[calc(100dvh-11rem)]">
                    <div class="min-h-0 overflow-y-auto p-5">
                        @foreach($panelGroups as [$name, $title, $options])
                            {{-- Garis pemisah di pembungkus: di <fieldset>, garisnya akan menembus <legend> --}}
                            <div @class(['mt-5 border-t border-sand-100 pt-5' => ! $loop->first])>
                                <fieldset>
                                    <legend class="label">{{ $title }}</legend>
                                    <div class="mt-1 flex flex-wrap gap-2">
                                        @foreach($options as $value => $label)
                                            <label class="cursor-pointer">
                                                {{-- Kunci '4' menjadi angka 4 di array PHP; bandingkan sebagai teks --}}
                                                <input type="radio" name="{{ $name }}" value="{{ $value }}" class="peer sr-only" @checked($filters[$name] === (string) $value)>
                                                <span class="inline-flex items-center rounded-full border border-sand-200 px-3 py-1.5 text-sm text-palm-900/80 transition hover:border-palm-800 peer-checked:border-palm-900 peer-checked:bg-palm-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-palm-500 peer-focus-visible:ring-offset-1">{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex flex-shrink-0 items-center justify-between gap-3 border-t border-sand-100 px-5 py-4">
                        <button type="button" class="py-2 text-sm font-semibold text-palm-800 underline-offset-4 hover:text-palm-950 hover:underline"
                                @click="$el.closest('#panel-filter').querySelectorAll('input[type=radio][value=\'\']').forEach((radio) => radio.checked = true); dirty = true">Atur ulang</button>
                        <button type="submit" class="btn-solid !px-5 !py-2.5">Tampilkan villa</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Hasil -->
    <section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8" aria-labelledby="hasil">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 py-6">
            <h2 id="hasil" class="text-sm text-palm-900/70">
                @if($totalActive === 0)
                    Belum ada villa yang tersedia
                @elseif($villas->hasPages())
                    Menampilkan <span class="font-semibold text-palm-950">{{ $villas->firstItem() }}–{{ $villas->lastItem() }}</span>
                    dari <span class="font-semibold text-palm-950">{{ $villas->total() }}</span> villa
                @else
                    Menampilkan <span class="font-semibold text-palm-950">{{ $villas->total() }}</span> villa
                @endif
            </h2>
            <span x-show="dirty" x-cloak class="text-sm font-medium text-clay-700">Tekan Cari untuk menerapkan</span>
        </div>

        @if($chips)
            <div class="-mt-1 mb-8 flex flex-wrap items-center gap-2">
                @foreach($chips as $key => $label)
                    <a href="{{ $urlWith([$key => null]) }}"
                       class="group/chip inline-flex items-center gap-1.5 rounded-full border border-sand-300 bg-white py-1.5 pl-3.5 pr-2.5 text-sm text-palm-950 transition hover:border-palm-800">
                        <span class="sr-only">Hapus filter</span>{{ $label }}
                        <svg class="h-3.5 w-3.5 text-palm-900/45 transition group-hover/chip:text-palm-950" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
                    </a>
                @endforeach
                <a href="{{ $urlWith(['search' => null, 'lokasi' => null, 'harga' => null, 'rating' => null]) }}"
                   class="ml-1 inline-flex py-1.5 text-sm font-semibold text-palm-800 underline-offset-4 hover:text-palm-950 hover:underline">Reset filter</a>
            </div>
        @endif

        @if($villas->isNotEmpty())
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($villas as $villa)
                    <article class="group overflow-hidden rounded-card border border-sand-200 bg-white shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal>
                        {{-- rounded-t mengikuti sudut kartu (rounded-card 3px dikurangi border 1px) agar foto transisinya tidak bersudut tajam --}}
                        <a href="{{ route('villa.detail', $villa->id) }}" class="relative block aspect-[4/3] overflow-hidden rounded-t-[2px] bg-sand-200" data-villa-photo="{{ $villa->id }}">
                            @if($villa->image_url)
                                <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-palm-900/30">
                                    <svg class="h-12 w-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10"/></svg>
                                </div>
                            @endif
                            {{-- Villa tanpa ulasan tidak diberi angka 0.0 yang menyesatkan --}}
                            <div class="absolute right-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-palm-900 shadow-soft">
                                @if($villa->review_count > 0 && (float) $villa->rating > 0)
                                    <svg class="h-3.5 w-3.5 text-clay-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
                                    <span class="sr-only">Rating</span>
                                    {{ number_format((float) $villa->rating, 1) }}
                                @else
                                    Belum ada ulasan
                                @endif
                            </div>
                        </a>

                        <div class="p-6">
                            <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-clay-600">
                                <x-icon name="location" class="h-4 w-4" />
                                {{ $villa->location }}
                            </p>
                            <h3 class="mt-2 line-clamp-1 font-display text-xl font-semibold text-palm-900">{{ $villa->name }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-palm-900/65">{{ $villa->description }}</p>

                            <div class="mt-5 flex items-center gap-4 border-y border-sand-100 py-3.5 text-xs font-medium text-palm-900/75">
                                <span class="flex items-center gap-1.5">
                                    <x-icon name="bedroom" class="h-5 w-5" />
                                    {{ $villa->bedrooms ?? 0 }} kamar
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <x-icon name="bath" class="h-5 w-5" />
                                    {{ $villa->bathrooms ?? 0 }} mandi
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <x-icon name="group" class="h-5 w-5" />
                                    {{ $villa->capacity ?? 0 }} tamu
                                </span>
                            </div>

                            <div class="mt-5 flex items-end justify-between">
                                <div>
                                    <p class="text-[11px] uppercase tracking-wider text-palm-900/50">Mulai dari</p>
                                    <p class="text-xl font-bold text-palm-900">Rp {{ number_format($villa->price_per_night ?? 0, 0, ',', '.') }}<span class="text-xs font-medium text-palm-900/50"> / malam</span></p>
                                </div>
                                <a href="{{ route('villa.detail', $villa->id) }}" class="btn-solid !px-5 !py-2.5">Lihat</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($villas->hasPages())
                @php
                    $pageLink = 'inline-flex items-center gap-2 py-2 text-sm font-semibold text-palm-800 transition hover:text-palm-950';
                    $arrowLeft = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6l-6-6 6-6"/></svg>';
                    $arrowRight = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>';
                @endphp
                <nav aria-label="Halaman daftar villa" class="mt-14 flex items-center justify-between gap-4 border-t border-sand-200 pt-6">
                    @if($villas->onFirstPage())
                        <span class="{{ $pageLink }} pointer-events-none !text-palm-900/30" aria-disabled="true">{!! $arrowLeft !!} Sebelumnya</span>
                    @else
                        <a href="{{ $villas->previousPageUrl() }}" rel="prev" class="{{ $pageLink }}">{!! $arrowLeft !!} Sebelumnya</a>
                    @endif

                    <p class="text-sm text-palm-900/60 sm:hidden">Halaman {{ $villas->currentPage() }} dari {{ $villas->lastPage() }}</p>
                    <ul role="list" class="hidden items-center gap-1 sm:flex">
                        @foreach($villas->linkCollection()->slice(1, -1) as $link)
                            <li>
                                @if($link['url'] === null)
                                    <span class="px-2 text-sm text-palm-900/40">…</span>
                                @elseif($link['active'])
                                    <span aria-current="page" class="flex h-10 min-w-[2.5rem] items-center justify-center rounded-card bg-palm-900 px-3 text-sm font-semibold text-white">{{ $link['label'] }}</span>
                                @else
                                    <a href="{{ $link['url'] }}" class="flex h-10 min-w-[2.5rem] items-center justify-center rounded-card px-3 text-sm font-semibold text-palm-900/70 transition hover:bg-sand-100 hover:text-palm-950"><span class="sr-only">Halaman</span> {{ $link['label'] }}</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    @if($villas->hasMorePages())
                        <a href="{{ $villas->nextPageUrl() }}" rel="next" class="{{ $pageLink }}">Berikutnya {!! $arrowRight !!}</a>
                    @else
                        <span class="{{ $pageLink }} pointer-events-none !text-palm-900/30" aria-disabled="true">Berikutnya {!! $arrowRight !!}</span>
                    @endif
                </nav>
            @endif
        @else
            <div class="border-y border-sand-200 py-16 sm:py-20" data-reveal>
                @if($totalActive === 0)
                    <p class="font-display text-2xl font-semibold text-palm-950 sm:text-3xl">Koleksi villa sedang kami siapkan.</p>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-palm-900/70">Silakan kembali lagi nanti.</p>
                @else
                    <p class="font-display text-2xl font-semibold text-palm-950 sm:text-3xl">Tidak ada villa yang cocok.</p>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-palm-900/70">Hapus salah satu filter di atas, atau coba kata kunci lain.</p>
                    <a href="{{ route('villas.index') }}" class="btn-ghost mt-7">Lihat semua villa</a>
                @endif
            </div>
        @endif
    </section>
</div>

<script>
    // Kolom filter yang kosong tidak ikut dikirim, agar URL tetap rapi
    // (?harga=500-1000, bukan ?search=&lokasi=&harga=500-1000&rating=&urutkan=)
    document.getElementById('villa-filter')?.addEventListener('formdata', function (e) {
        for (const [key, value] of [...e.formData.entries()]) {
            if (value === '') e.formData.delete(key);
        }
    });
</script>

@endsection
