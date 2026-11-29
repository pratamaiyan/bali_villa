@extends('layouts.admin')

@section('title', 'Tambah Villa - Admin Bali Villa')

@section('content')

<a href="{{ route('admin.villas') }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke villa
</a>

<div class="mt-5">
    <p class="eyebrow">Villa baru</p>
    <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Tambah villa</h1>
    <p class="mt-2 text-sm text-palm-900/65">Masukkan detail villa untuk ditambahkan ke sistem.</p>
</div>

@include('admin._villa-form', ['action' => route('admin.villa.store')])

@endsection
