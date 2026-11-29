@extends('layouts.admin')

@section('title', 'Detail Pengguna - Admin Bali Villa')

@section('content')

@php
    $userBookings = $user->bookings()->orderBy('created_at', 'desc')->get();
@endphp

<a href="{{ route('admin.users') }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke pengguna
</a>

<!-- Header -->
<div class="mt-5 flex items-center gap-5">
    <span class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-full {{ $user->role === 'admin' ? 'bg-clay-500' : 'bg-palm-800' }} font-display text-2xl font-semibold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
    <div class="min-w-0">
        <p class="eyebrow">{{ $user->role === 'admin' ? 'Administrator' : 'Customer' }}</p>
        <h1 class="mt-1 truncate font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">{{ $user->name }}</h1>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">

    <!-- Left -->
    <div class="space-y-6 lg:col-span-2">

        <!-- Info -->
        <div class="card p-6">
            <h2 class="font-display text-xl font-semibold text-palm-900">Informasi personal</h2>
            <dl class="mt-5 divide-y divide-sand-100 text-sm">
                <div class="flex justify-between gap-4 py-3"><dt class="text-palm-900/60">Nama</dt><dd class="font-semibold text-palm-900">{{ $user->name }}</dd></div>
                <div class="flex justify-between gap-4 py-3"><dt class="text-palm-900/60">Email</dt><dd class="break-all text-right font-semibold text-palm-900">{{ $user->email }}</dd></div>
                <div class="flex justify-between gap-4 py-3"><dt class="text-palm-900/60">Telepon</dt><dd class="font-semibold text-palm-900">{{ $user->phone ?? '-' }}</dd></div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-palm-900/60">Verifikasi email</dt>
                    <dd>
                        @if($user->email_verified_at)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-palm-50 px-3 py-1 text-xs font-semibold text-palm-700 ring-1 ring-inset ring-palm-200">Terverifikasi</span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-sand-100 px-3 py-1 text-xs font-semibold text-palm-900/70 ring-1 ring-inset ring-sand-200">Belum diverifikasi</span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4 py-3"><dt class="text-palm-900/60">Terdaftar</dt><dd class="font-semibold text-palm-900">{{ $user->created_at->format('d M Y H:i') }}</dd></div>
            </dl>
        </div>

        <!-- History -->
        <div class="card overflow-hidden">
            <div class="px-6 py-5">
                <h2 class="font-display text-xl font-semibold text-palm-900">Riwayat booking</h2>
            </div>

            @if($userBookings->count() > 0)
                <div class="divide-y divide-sand-100 border-t border-sand-100">
                    @foreach($userBookings as $booking)
                        <a href="{{ route('admin.booking.show', $booking->id) }}" class="flex flex-col gap-3 px-6 py-5 transition hover:bg-sand-50 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-palm-900">{{ $booking->villa_name }}</p>
                                <p class="mt-0.5 text-xs text-palm-900/55">{{ $booking->villa_location }}</p>
                                <p class="mt-2 text-sm text-palm-900/70">
                                    {{ $booking->check_in_date->format('d M') }} &rarr; {{ $booking->check_out_date->format('d M Y') }}
                                    &middot; {{ abs($booking->number_of_nights) }} malam
                                </p>
                            </div>
                            <div class="flex items-center gap-4 sm:flex-col sm:items-end sm:gap-2">
                                <p class="font-bold text-palm-900">Rp {{ number_format(abs($booking->total_price), 0, ',', '.') }}</p>
                                <x-status-badge :status="$booking->status" />
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="border-t border-sand-100 px-6 py-12 text-center text-sm text-palm-900/60">Pengguna ini belum memiliki booking.</p>
            @endif
        </div>
    </div>

    <!-- Right -->
    <aside>
        <div class="card divide-y divide-sand-100">
            <div class="p-6 text-center">
                <p class="text-sm text-palm-900/60">Total booking</p>
                <p class="mt-1 font-display text-4xl font-semibold text-palm-900">{{ $totalBookings }}</p>
            </div>
            <div class="p-6 text-center">
                <p class="text-sm text-palm-900/60">Total pengeluaran</p>
                <p class="mt-1 font-display text-3xl font-semibold text-palm-900">Rp {{ number_format(abs($totalSpent), 0, ',', '.') }}</p>
            </div>
            <div class="p-6 text-center">
                <p class="text-sm text-palm-900/60">Rata-rata per booking</p>
                <p class="mt-1 font-display text-2xl font-semibold text-palm-900">
                    @if($totalBookings > 0)
                        Rp {{ number_format(abs($totalSpent) / $totalBookings, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </p>
            </div>
            <div class="p-6 text-center">
                <p class="text-sm text-palm-900/60">Member sejak</p>
                <p class="mt-1 font-semibold text-palm-900">{{ $user->created_at->format('d M Y') }}</p>
                <p class="mt-0.5 text-xs text-palm-900/50">{{ $user->created_at->diffForHumans() }}</p>
            </div>
        </div>
    </aside>
</div>

@endsection
