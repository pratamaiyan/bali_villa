@extends('layouts.app')

@section('title', 'Cek Pesanan - Bali Villa')

@section('content')

<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
    <div class="grid gap-12 lg:grid-cols-12 lg:items-start lg:gap-10">
        <div class="lg:col-span-5">
            <h1 class="font-display text-5xl font-medium leading-none text-palm-950 sm:text-6xl" data-reveal="mist">Cek pesanan</h1>
            <p class="mt-6 max-w-md leading-relaxed text-palm-900/70" data-reveal>
                Masukkan email dan kode pesanan untuk melihat status, membatalkan, atau memberi ulasan.
            </p>

            <dl class="mt-10 max-w-md border-t border-sand-200 text-sm" data-reveal>
                <div class="border-b border-sand-200 py-5">
                    <dt class="font-semibold text-palm-950">Di mana kode pesanan saya?</dt>
                    <dd class="mt-1.5 leading-relaxed text-palm-900/70">Kode muncul di halaman pesanan begitu Anda memesan, dan tertulis lagi di email saat pesanan dikonfirmasi. Bentuknya seperti <span class="whitespace-nowrap font-semibold text-palm-950">BV-7K2M9QXA</span>.</dd>
                </div>
                <div class="border-b border-sand-200 py-5">
                    <dt class="font-semibold text-palm-950">Kode hilang?</dt>
                    <dd class="mt-1.5 leading-relaxed text-palm-900/70">
                        <a href="{{ route('contact', ['subjek' => 'booking']) }}#kirim-pesan" class="font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">Hubungi kami</a>
                        dari email yang dipakai saat memesan.
                    </dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-6 lg:col-start-7">
            <form method="POST" action="{{ route('booking.lookup.submit') }}" class="space-y-6 rounded-card border border-sand-200 bg-white p-6 sm:p-10"
                  x-data="{ busy: false }" @submit="busy = true" @pageshow.window="busy = false" data-reveal>
                @csrf

                <div>
                    <label class="input-label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email"
                           placeholder="nama@email.com" class="input @error('email') !border-red-400 @enderror" required>
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="input-label" for="code">Kode pesanan</label>
                    <input id="code" type="text" name="code" value="{{ old('code', $code) }}" maxlength="20" autocomplete="off" spellcheck="false"
                           placeholder="BV-XXXXXXXX" class="input font-display !text-xl uppercase tracking-[0.18em] @error('code') !border-red-400 @enderror" required>
                    @error('code')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <button type="submit" :disabled="busy" class="btn-ink w-full !py-4">
                    <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    <span x-text="busy ? 'Mencari pesanan...' : 'Lihat pesanan'">Lihat pesanan</span>
                </button>
            </form>
        </div>
    </div>
</section>

@endsection
