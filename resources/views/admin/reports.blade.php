@extends('layouts.admin')

@section('title', 'Laporan - Admin Bali Villa')

@section('content')

@php
    $byStatus = $bookingsByStatus->pluck('count', 'status');
    $activeBookings = max($totalBookings - $cancelledBookings, 0);
    $bookingsPerGuest = $totalGuests > 0 ? $totalBookings / $totalGuests : 0;
    $avgBookingValue = $activeBookings > 0 ? abs($totalRevenue) / $activeBookings : 0;
    $cancellationRate = $totalBookings > 0 ? ($cancelledBookings / $totalBookings) * 100 : 0;

    $statusMeta = [
        'pending'   => ['Menunggu',     'bg-amber-500', 'text-amber-700'],
        'confirmed' => ['Dikonfirmasi', 'bg-sky-500',   'text-sky-700'],
        'completed' => ['Selesai',      'bg-palm-500',  'text-palm-700'],
        'cancelled' => ['Dibatalkan',   'bg-red-500',   'text-red-700'],
    ];

    $metrics = [
        ['Total pendapatan', 'Rp ' . number_format(abs($totalRevenue), 0, ',', '.'), 'bg-palm-100 text-palm-800', 'M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8c1.1 0 2.1.4 2.6 1M12 8V6m0 10v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Total booking', $totalBookings, 'bg-sand-200 text-palm-800', 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
        ['Total tamu', $totalGuests, 'bg-palm-100 text-palm-800', 'M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M10 10a4 4 0 100-8 4 4 0 000 8zM21 20v-2a4 4 0 00-3-3.87'],
        ['Booking dibatalkan', $cancelledBookings, 'bg-red-100 text-red-600', 'M6 18L18 6M6 6l12 12'],
    ];
@endphp

<!-- Header -->
<div>
    <p class="eyebrow">Analitik</p>
    <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Laporan</h1>
    <p class="mt-2 text-sm text-palm-900/65">Analisis data dan performa Bali Villa.</p>
</div>

<!-- Metrics -->
<div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($metrics as [$label, $value, $iconClass, $icon])
        <div class="card p-6">
            <div class="flex items-center justify-between gap-3">
                <p class="min-w-0 text-sm font-medium text-palm-900/65">{{ $label }}</p>
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl {{ $iconClass }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </span>
            </div>
            {{-- Nilai memakai lebar penuh kartu; ukuran diperkecil saat 4 kolom agar nominal rupiah tidak terpotong --}}
            <p class="mt-3 font-display text-2xl font-semibold text-palm-900 sm:text-3xl xl:text-2xl 2xl:text-3xl">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">

    <!-- Status distribution -->
    <div class="card p-6">
        <h2 class="font-display text-xl font-semibold text-palm-900">Distribusi status booking</h2>
        @if($bookingsByStatus->count() > 0)
            <div class="mt-6 space-y-5">
                @foreach($bookingsByStatus as $row)
                    @php
                        $percentage = $totalBookings > 0 ? ($row->count / $totalBookings) * 100 : 0;
                        [$label, $bar, $text] = $statusMeta[$row->status] ?? [ucfirst($row->status), 'bg-gray-500', 'text-gray-700'];
                    @endphp
                    <div>
                        <div class="mb-2 flex items-baseline justify-between">
                            <span class="text-sm font-semibold text-palm-900">{{ $label }}</span>
                            <span class="text-sm font-bold {{ $text }}">{{ $row->count }} <span class="font-medium text-palm-900/50">({{ number_format($percentage, 1) }}%)</span></span>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-sand-100">
                            <div class="h-full rounded-full {{ $bar }}" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-6 text-sm text-palm-900/60">Belum ada data booking.</p>
        @endif
    </div>

    <!-- Performance -->
    <div class="card p-6">
        <h2 class="font-display text-xl font-semibold text-palm-900">Indikator performa</h2>
        <div class="mt-6 space-y-4">
            <div class="rounded-2xl bg-palm-50 p-5">
                <p class="text-sm font-semibold text-palm-700">Booking per tamu</p>
                <p class="mt-1 font-display text-3xl font-semibold text-palm-900">{{ number_format($bookingsPerGuest, 2, ',', '.') }}</p>
                <p class="mt-1 text-xs text-palm-900/55">Rata-rata jumlah booking tiap email tamu</p>
            </div>
            <div class="rounded-2xl bg-sand-100 p-5">
                <p class="text-sm font-semibold text-palm-800">Rata-rata nilai booking</p>
                <p class="mt-1 font-display text-3xl font-semibold text-palm-900">Rp {{ number_format($avgBookingValue, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-palm-900/55">Per booking, tidak termasuk yang dibatalkan</p>
            </div>
            <div class="rounded-2xl bg-red-50 p-5">
                <p class="text-sm font-semibold text-red-700">Tingkat pembatalan</p>
                <p class="mt-1 font-display text-3xl font-semibold text-palm-900">{{ number_format($cancellationRate, 1, ',', '.') }}%</p>
                <p class="mt-1 text-xs text-palm-900/55">{{ $cancelledBookings }} dari {{ $totalBookings }} booking</p>
            </div>
        </div>
    </div>
</div>

<!-- Summary -->
<div class="card mt-8 overflow-hidden">
    <div class="px-6 py-5">
        <h2 class="font-display text-xl font-semibold text-palm-900">Ringkasan</h2>
    </div>
    <dl class="divide-y divide-sand-100 border-t border-sand-100 text-sm">
        <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/65">Total pendapatan</dt><dd class="font-bold text-palm-900">Rp {{ number_format(abs($totalRevenue), 0, ',', '.') }}</dd></div>
        <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/65">Total booking</dt><dd class="font-bold text-palm-900">{{ $totalBookings }}</dd></div>
        <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/65">Total tamu</dt><dd class="font-bold text-palm-900">{{ $totalGuests }}</dd></div>
        <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/65">Booking menunggu</dt><dd class="font-bold text-amber-700">{{ $byStatus['pending'] ?? 0 }}</dd></div>
        <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/65">Booking dikonfirmasi</dt><dd class="font-bold text-sky-700">{{ $byStatus['confirmed'] ?? 0 }}</dd></div>
        <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/65">Booking selesai</dt><dd class="font-bold text-palm-700">{{ $byStatus['completed'] ?? 0 }}</dd></div>
        <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/65">Booking dibatalkan</dt><dd class="font-bold text-red-700">{{ $cancelledBookings }}</dd></div>
    </dl>
</div>

@endsection
