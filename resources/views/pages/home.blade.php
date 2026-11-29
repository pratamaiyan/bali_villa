@extends('layouts.app')

@section('title', 'Bali Villa - Temukan Villa Impian Anda di Bali')

@section('content')

@php
    $featured = \App\Models\Villa::where('is_active', true)->orderByDesc('rating')->orderByDesc('created_at')->take(3)->get();
@endphp

<!-- Hero -->
<section class="relative isolate overflow-hidden bg-palm-950">
    {{-- Pembungkus untuk parallax; foto di dalamnya memakai ken burns (lihat layouts/_motion).
         srcset: browser memilih ukuran sesuai lebar layar, jadi HP tidak mengunduh versi 2000px. --}}
    <div class="absolute inset-0 -z-10" data-parallax>
        <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=2000&q=60"
             srcset="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=800&q=60 800w,
                     https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1200&q=60 1200w,
                     https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1600&q=60 1600w,
                     https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=2000&q=60 2000w"
             sizes="100vw"
             alt="Kolam renang villa tropis dengan gazebo beratap jerami" class="h-full w-full object-cover opacity-70" data-kenburns>
    </div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-palm-950/70 via-palm-950/30 to-palm-950/80"></div>

    <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 sm:py-32 lg:px-8 lg:py-40">
        <p class="eyebrow !text-clay-300" data-intro="mist" style="--intro: 80ms">Villa pilihan di Pulau Dewata</p>
        {{-- Tiap kata muncul dari kabut secara bergiliran --}}
        <h1 class="mt-5 max-w-3xl font-display text-5xl font-semibold leading-[1.05] tracking-tight text-white sm:text-6xl lg:text-7xl">
            @foreach(explode(' ', 'Menginap di tempat yang membuat Bali terasa seperti rumah.') as $word)
                <span class="hero-word" data-intro="mist" style="--intro: {{ 180 + $loop->index * 50 }}ms">{{ $word }}</span>
            @endforeach
        </h1>
        <p class="mt-6 max-w-xl text-lg leading-relaxed text-sand-100/80" data-intro style="--intro: 640ms">
            Villa privat dengan kolam renang, pemandangan sawah, dan pantai. Dikurasi satu per satu, dipesan dalam hitungan menit.
        </p>
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('villas.index') }}" class="btn-clay" data-intro style="--intro: 760ms">Jelajahi Villa</a>
            <a href="{{ url('/about') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/10" data-intro style="--intro: 840ms">Tentang Kami</a>
        </div>
    </div>
</section>

<!-- Featured Villas -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow" data-reveal>Pilihan kami</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900 sm:text-5xl" data-reveal="mist">Villa unggulan</h2>
            </div>
            <a href="{{ route('villas.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-palm-800 transition hover:gap-3" data-reveal="fade">
                Lihat semua villa
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
            </a>
        </div>

        @if($featured->count() > 0)
        <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
            @foreach($featured as $villa)
            <a href="{{ route('villa.detail', $villa->id) }}" class="group block" data-reveal>
                <div class="relative aspect-[4/5] overflow-hidden rounded-card bg-sand-200" data-villa-photo="{{ $villa->id }}">
                    @if($villa->image_url)
                        <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-palm-950/70 via-transparent to-transparent"></div>
                    <div class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-palm-900 shadow-soft">
                        <svg class="h-3.5 w-3.5 text-clay-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z"/></svg>
                        {{ number_format($villa->rating ?? 0, 1) }}
                    </div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sand-200">{{ $villa->location }}</p>
                        <h3 class="mt-1.5 font-display text-2xl font-semibold leading-snug">{{ $villa->name }}</h3>
                        <p class="mt-3 text-sm text-sand-100/90">
                            <span class="text-lg font-bold text-white">Rp {{ number_format($villa->price_per_night, 0, ',', '.') }}</span> / malam
                        </p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="card rounded-card mt-12 p-12 text-center text-palm-900/60" data-reveal>Villa akan segera hadir. Silakan kembali lagi nanti.</div>
        @endif
    </div>
</section>

<!-- Why Choose Us -->
<section class="bg-sand-100 py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow" data-reveal>Mengapa Bali Villa</p>
            <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900 sm:text-5xl" data-reveal="mist">Liburan tenang dimulai dari pemesanan yang tenang</h2>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="card rounded-card group p-8 transition duration-300 hover:shadow-lift motion-safe:hover:-translate-y-1" data-reveal>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-palm-100 transition duration-500 motion-safe:group-hover:-rotate-6 motion-safe:group-hover:scale-110">
                    <x-icon name="accept" class="h-7 w-7" />
                </div>
                <h3 class="mt-6 font-display text-xl font-semibold text-palm-900">Villa terverifikasi</h3>
                <p class="mt-3 text-sm leading-relaxed text-palm-900/70">Setiap villa kami kunjungi dan nilai langsung, ditambah ulasan nyata dari tamu yang pernah menginap.</p>
            </div>
            <div class="card rounded-card group p-8 transition duration-300 hover:shadow-lift motion-safe:hover:-translate-y-1" data-reveal>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-clay-100 transition duration-500 motion-safe:group-hover:-rotate-6 motion-safe:group-hover:scale-110">
                    <x-icon name="wallet" class="h-7 w-7" />
                </div>
                <h3 class="mt-6 font-display text-xl font-semibold text-palm-900">Harga transparan</h3>
                <p class="mt-3 text-sm leading-relaxed text-palm-900/70">Total biaya terlihat jelas sebelum Anda memesan, tanpa biaya tersembunyi di akhir.</p>
            </div>
            <div class="card rounded-card group p-8 transition duration-300 hover:shadow-lift motion-safe:hover:-translate-y-1" data-reveal>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sand-200 transition duration-500 motion-safe:group-hover:-rotate-6 motion-safe:group-hover:scale-110">
                    <x-icon name="cancel-event" class="h-7 w-7" />
                </div>
                <h3 class="mt-6 font-display text-xl font-semibold text-palm-900">Pembatalan fleksibel</h3>
                <p class="mt-3 text-sm leading-relaxed text-palm-900/70">Rencana berubah? Batalkan pemesanan lewat menu Cek Pesanan dengan email dan kode pesanan Anda.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="px-4 py-24 sm:px-6 lg:px-8">
    <div class="relative mx-auto max-w-6xl overflow-hidden rounded-card bg-palm-900 px-8 py-16 text-center sm:px-16" data-reveal="zoom">
        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-clay-500/20 blur-3xl" data-drift style="--drift: 18s; --dx: -56px; --dy: 40px"></div>
        <div class="absolute -bottom-20 -left-10 h-64 w-64 rounded-full bg-palm-500/30 blur-3xl" data-drift style="--drift: 23s; --dx: 64px; --dy: -32px"></div>
        <div class="relative">
            <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold leading-tight tracking-tight text-white sm:text-5xl">Siap menemukan villa impian Anda?</h2>
            <p class="mx-auto mt-5 max-w-xl text-sand-100/75">Pilih tanggal, pilih villa, dan biarkan kami urus sisanya.</p>
            <a href="{{ route('villas.index') }}" class="btn-clay mt-9">Mulai Pesan Sekarang</a>
        </div>
    </div>
</section>

@endsection
