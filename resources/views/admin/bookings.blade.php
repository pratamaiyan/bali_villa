@extends('layouts.admin')

@section('title', 'Kelola Booking - Admin Bali Villa')

@section('content')

@php
    $counts = App\Models\Booking::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
    $summary = [
        ['Total', $counts->sum(), 'text-palm-900'],
        ['Menunggu', $counts['pending'] ?? 0, 'text-amber-600'],
        ['Dikonfirmasi', $counts['confirmed'] ?? 0, 'text-sky-600'],
        ['Selesai', $counts['completed'] ?? 0, 'text-palm-600'],
        ['Dibatalkan', $counts['cancelled'] ?? 0, 'text-red-600'],
    ];
@endphp

<!-- Header -->
<div>
    <p class="eyebrow">Manajemen</p>
    <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Kelola booking</h1>
    <p class="mt-2 text-sm text-palm-900/65">Semua pemesanan villa dari customer.</p>
</div>

<!-- Summary -->
<div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-5">
    @foreach($summary as [$label, $value, $color])
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">{{ $label }}</p>
            <p class="mt-2 font-display text-3xl font-semibold {{ $color }}">{{ $value }}</p>
        </div>
    @endforeach
</div>

<!-- Table -->
<div class="card mt-8 overflow-hidden">
    @if($bookings->count() > 0)
        <div class="overflow-x-auto">
            <table class="table-stack w-full min-w-[56rem] text-sm">
                <thead>
                    <tr class="border-b border-sand-100 bg-sand-50 text-left text-xs font-semibold uppercase tracking-wider text-palm-900/55">
                        <th class="px-6 py-3.5">ID</th>
                        <th class="px-6 py-3.5">Customer</th>
                        <th class="px-6 py-3.5">Villa</th>
                        <th class="px-6 py-3.5">Menginap</th>
                        <th class="px-6 py-3.5">Total</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand-100">
                    @foreach($bookings as $booking)
                        <tr class="transition hover:bg-sand-50">
                            <td data-head class="px-6 py-4 font-semibold text-palm-900">
                                #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
                                <p class="mt-0.5 whitespace-nowrap text-xs font-medium text-palm-900/55">{{ $booking->code }}</p>
                            </td>
                            <td data-label="Customer" class="px-6 py-4">
                                <div>
                                <p class="font-semibold text-palm-900">{{ $booking->guest_name }}</p>
                                <p class="mt-0.5 break-all text-xs text-palm-900/55">{{ $booking->email }}</p>
                                </div>
                            </td>
                            <td data-label="Villa" class="px-6 py-4">
                                <div>
                                <p class="text-palm-900">{{ $booking->villa_name }}</p>
                                <p class="mt-0.5 text-xs text-palm-900/55">{{ $booking->villa_location }}</p>
                                </div>
                            </td>
                            <td data-label="Menginap" class="whitespace-nowrap px-6 py-4 text-palm-900/75">
                                <div>
                                {{ $booking->check_in_date->format('d M') }} &rarr; {{ $booking->check_out_date->format('d M Y') }}
                                <p class="mt-0.5 text-xs text-palm-900/55">{{ abs($booking->number_of_nights) }} malam</p>
                                </div>
                            </td>
                            <td data-label="Total" class="whitespace-nowrap px-6 py-4 font-semibold text-palm-900">Rp {{ number_format(abs($booking->total_price), 0, ',', '.') }}</td>
                            <td data-label="Status" class="px-6 py-4"><x-status-badge :status="$booking->status" /></td>
                            <td data-actions class="px-6 py-4 text-right">
                                <a href="{{ route('admin.booking.show', $booking->id) }}" class="font-semibold text-palm-800 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="border-t border-sand-100 bg-sand-50 px-6 py-4">
                {{ $bookings->links() }}
            </div>
        @endif
    @else
        <div class="px-6 py-20 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-sand-200 text-palm-800">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
            </div>
            <h3 class="mt-5 font-display text-xl font-semibold text-palm-900">Belum ada booking</h3>
            <p class="mt-1 text-sm text-palm-900/60">Tidak ada pemesanan untuk ditampilkan.</p>
        </div>
    @endif
</div>

@endsection
