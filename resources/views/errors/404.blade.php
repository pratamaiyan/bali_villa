@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan - Bali Villa')

@section('content')

{{-- Juga tampil untuk villa yang sudah dinonaktifkan admin (VillaController::show) --}}
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
    <p class="kicker">Kesalahan 404</p>
    <h1 class="mt-5 max-w-3xl font-display text-5xl font-medium leading-[1.05] text-palm-950 sm:text-6xl lg:text-7xl">Halaman ini tidak ditemukan.</h1>
    <p class="mt-6 max-w-xl leading-relaxed text-palm-900/70">
        Tautannya mungkin salah ketik, atau villa yang Anda cari sudah tidak tersedia. Villa lain yang bisa dipesan ada di daftar villa.
    </p>
    <div class="mt-10 flex flex-wrap gap-3">
        <a href="{{ route('villas.index') }}" class="btn-ink">Lihat daftar villa</a>
        <a href="{{ url('/') }}" class="btn-line">Ke beranda</a>
    </div>
</section>

@endsection
