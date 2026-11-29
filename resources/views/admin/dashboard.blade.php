@extends('layouts.admin')

@section('title', 'Dashboard - Admin Bali Villa')

@section('content')

@php
    $totalVillas = App\Models\Villa::count();
    $stats = [
        ['Total pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'), 'Tidak termasuk booking dibatalkan', 'bg-palm-100 text-palm-800', 'wallet'],
        ['Total booking', $totalBookings, $confirmedBookings . ' sudah dikonfirmasi', 'bg-sand-200 text-palm-800', 'calendar-outline'],
        ['Menunggu konfirmasi', $pendingBookings, 'Perlu ditinjau', 'bg-clay-100 text-clay-600', 'file'],
        ['Total tamu', $totalGuests, $totalVillas . ' villa terdaftar', 'bg-palm-100 text-palm-800', 'group'],
    ];
@endphp

<!-- Header -->
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Ringkasan</p>
        <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Dashboard</h1>
        <p class="mt-2 text-sm text-palm-900/65">Pantau aktivitas Bali Villa dari satu tempat.</p>
    </div>
    <a href="{{ route('admin.villa.create') }}" class="btn-solid self-start sm:self-auto">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
        Tambah villa
    </a>
</div>

<!-- Stats -->
<div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($stats as [$label, $value, $hint, $iconClass, $icon])
        <div class="card p-6">
            <div class="flex items-center justify-between gap-3">
                <p class="min-w-0 text-sm font-medium text-palm-900/65">{{ $label }}</p>
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl {{ $iconClass }}">
                    <x-icon :name="$icon" class="h-6 w-6" />
                </span>
            </div>
            {{-- Nilai memakai lebar penuh kartu; ukuran diperkecil saat 4 kolom agar nominal rupiah tidak terpotong --}}
            <p class="mt-3 font-display text-2xl font-semibold text-palm-900 sm:text-3xl xl:text-2xl 2xl:text-3xl">{{ $value }}</p>
            <p class="mt-4 text-xs text-palm-900/50">{{ $hint }}</p>
        </div>
    @endforeach
</div>

@if($pendingBookings > 0)
    <a href="{{ route('admin.bookings') }}" class="mt-6 flex items-center justify-between gap-4 rounded-2xl border border-clay-200 bg-clay-50 px-6 py-4 transition hover:border-clay-300">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-clay-500 text-sm font-bold text-white">{{ $pendingBookings }}</span>
            <p class="text-sm font-semibold text-palm-900">
                {{ $pendingBookings }} booking menunggu konfirmasi
                <span class="font-normal text-palm-900/60">&middot; tinjau sekarang</span>
            </p>
        </div>
        <svg class="h-5 w-5 text-clay-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
    </a>
@endif

<!-- Recent bookings -->
<div class="card mt-8 overflow-hidden">
    <div class="flex items-center justify-between px-6 py-5">
        <h2 class="font-display text-xl font-semibold text-palm-900">Booking terbaru</h2>
        <a href="{{ route('admin.bookings') }}" class="inline-block py-2 text-sm font-semibold text-palm-800 hover:underline">Lihat semua</a>
    </div>

    @if($recentBookings->count() > 0)
        <div class="overflow-x-auto">
            <table class="table-stack w-full min-w-[40rem] text-sm">
                <thead>
                    <tr class="border-y border-sand-100 bg-sand-50 text-left text-xs font-semibold uppercase tracking-wider text-palm-900/55">
                        <th class="px-6 py-3.5">Villa</th>
                        <th class="px-6 py-3.5">Customer</th>
                        <th class="px-6 py-3.5">Check-in</th>
                        <th class="px-6 py-3.5">Total</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand-100">
                    @foreach($recentBookings as $booking)
                        <tr class="transition hover:bg-sand-50">
                            <td data-head class="px-6 py-4 font-semibold text-palm-900">{{ $booking->villa_name }}</td>
                            <td data-label="Customer" class="px-6 py-4 text-palm-900/75">{{ $booking->guest_name }}</td>
                            <td data-label="Check-in" class="px-6 py-4 text-palm-900/75">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td>
                            <td data-label="Total" class="px-6 py-4 font-semibold text-palm-900">Rp {{ number_format(abs($booking->total_price), 0, ',', '.') }}</td>
                            <td data-label="Status" class="px-6 py-4"><x-status-badge :status="$booking->status" /></td>
                            <td data-actions class="px-6 py-4 text-right">
                                <a href="{{ route('admin.booking.show', $booking->id) }}" class="font-semibold text-palm-800 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="border-t border-sand-100 px-6 py-14 text-center">
            <p class="font-display text-lg font-semibold text-palm-900">Belum ada booking</p>
            <p class="mt-1 text-sm text-palm-900/60">Booking baru dari customer akan muncul di sini.</p>
        </div>
    @endif
</div>

@endsection
