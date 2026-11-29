@extends('layouts.auth')

@section('title', 'Masuk Admin - Bali Villa')

@section('content')

<div x-data="{ show: false, busy: false }" @pageshow.window="busy = false"
     class="grid items-center gap-8 md:grid-cols-2 md:gap-14">

    <!-- Kiri: sapaan -->
    <div>
        <h1 class="font-display text-3xl font-medium leading-tight tracking-tight text-palm-900 md:text-4xl">Masuk Admin</h1>
        <p class="mt-2 text-sm text-palm-900/80 md:text-base">Khusus pengelola Bali Villa.</p>
    </div>

    <!-- Kanan: form -->
    <div>

    @if ($message = session('success'))
        <div class="mt-5 flex items-start gap-2.5 rounded-lg border border-palm-200 bg-palm-50 px-3.5 py-3 text-[13px] text-palm-800" role="status">
            <svg class="mt-px h-4 w-4 flex-shrink-0 text-palm-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ $message }}</span>
        </div>
    @endif

    @if ($message = session('error'))
        <div class="mt-5 flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-3 text-[13px] text-red-700" role="alert">
            <svg class="mt-px h-4 w-4 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3.5h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ $message }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-4" @submit="busy = true" novalidate>
        @csrf

        <div>
            <label class="auth-label" for="email">Alamat email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus required
                   @error('email') aria-invalid="true" @enderror
                   class="auth-input @error('email') !border-red-400 !ring-4 !ring-red-100 @enderror">
            @error('email')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="auth-label" for="password">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" name="password" autocomplete="current-password" required
                       @error('password') aria-invalid="true" @enderror
                       class="auth-input !pr-11 @error('password') !border-red-400 !ring-4 !ring-red-100 @enderror">
                <button type="button" @click="show = !show" class="absolute right-1.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md text-palm-900/60 transition hover:bg-sand-100 hover:text-palm-900" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                    <svg x-show="!show" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12zm10 3a3 3 0 100-6 3 3 0 000 6z"/></svg>
                    <svg x-show="show" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a3 3 0 004.2 4.2M9.9 5.1A10 10 0 0112 5c6.4 0 10 7 10 7a17 17 0 01-3.2 4.2M6.6 6.6A17 17 0 002 12s3.6 7 10 7c1.7 0 3.2-.4 4.6-1"/></svg>
                </button>
            </div>
            @error('password')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>

        <label class="flex cursor-pointer items-center gap-2 text-[13px] text-palm-900/80">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded accent-palm-800" @checked(old('remember'))>
            Ingat saya
        </label>

        <div class="pt-2">
            <button type="submit" :disabled="busy" class="auth-btn">
                <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                <span x-text="busy ? 'Memproses...' : 'Masuk'">Masuk</span>
            </button>
        </div>
    </form>
    </div>
</div>

@endsection
