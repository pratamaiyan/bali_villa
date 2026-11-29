@extends('layouts.admin')

@section('title', 'Edit Villa - Admin Bali Villa')

@section('content')

<a href="{{ route('admin.villas') }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke villa
</a>

<div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Edit villa</p>
        <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">{{ $villa->name }}</h1>
        <p class="mt-2 text-sm text-palm-900/65">Perbarui informasi villa ini.</p>
    </div>
    <span class="self-start rounded-full bg-sand-200 px-3 py-1 text-xs font-bold text-palm-900/70">ID: {{ $villa->id }}</span>
</div>

@include('admin._villa-form', ['action' => route('admin.villa.update', $villa->id)])

<!-- Danger zone (di luar form utama; form bersarang tidak valid) -->
<div class="mt-6 rounded-2xl border border-red-200 bg-red-50/60 p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-display text-lg font-semibold text-red-900">Zona berbahaya</h2>
            @if($villa->is_active)
                <p class="mt-1 text-sm text-red-800/80">Nonaktifkan villa untuk menyembunyikannya dari customer. Data tidak akan dihapus.</p>
            @else
                <p class="mt-1 text-sm text-red-800/80">Villa ini sedang nonaktif. Aktifkan kembali lewat pengaturan status di atas.</p>
            @endif
        </div>
        @if($villa->is_active)
            <x-confirm-action
                :action="route('admin.villa.deactivate', $villa->id)"
                title="Nonaktifkan villa?"
                message="Villa akan disembunyikan dari halaman customer. Data tidak dihapus dan villa dapat diaktifkan kembali kapan saja."
                confirm="Ya, nonaktifkan">
                <x-slot:trigger>
                    <button type="button" class="btn-danger-solid !py-2.5">Nonaktifkan villa</button>
                </x-slot:trigger>
            </x-confirm-action>
        @endif
    </div>
</div>

@endsection
