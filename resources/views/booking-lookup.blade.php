@extends('layouts.app')

@section('title', 'Cek Pesanan - Bali Villa')

@section('content')

<section class="mx-auto max-w-md px-4 py-14 sm:px-6">

    <p class="eyebrow" data-reveal>Pesanan</p>
    <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900" data-reveal="mist">Cek pesanan</h1>
    <p class="mt-3 text-sm leading-relaxed text-palm-900/65" data-reveal>
        Masukkan email dan kode pesanan untuk melihat status, membatalkan, atau memberi ulasan.
    </p>

    <form method="POST" action="{{ route('booking.lookup.submit') }}" class="card rounded-card mt-8 space-y-5 p-6 sm:p-8"
          x-data="{ busy: false }" @submit="busy = true" @pageshow.window="busy = false" data-reveal>
        @csrf

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email"
                   placeholder="nama@email.com" class="field @error('email') !border-red-400 @enderror" required>
            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="code">Kode pesanan</label>
            <input id="code" type="text" name="code" value="{{ old('code', $code) }}" maxlength="20" autocomplete="off" spellcheck="false"
                   placeholder="BV-XXXXXXXX" class="field uppercase tracking-widest @error('code') !border-red-400 @enderror" required>
            @error('code')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <button type="submit" :disabled="busy" class="btn-solid w-full">
            <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
            <span x-text="busy ? 'Mencari pesanan...' : 'Lihat pesanan'">Lihat pesanan</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-palm-900/65" data-reveal="fade">
        Kode hilang? <a href="{{ route('contact') }}" class="font-semibold text-palm-800 hover:underline">Hubungi kami</a>.
    </p>
</section>

@endsection
