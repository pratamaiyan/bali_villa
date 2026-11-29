@extends('layouts.admin')

@section('title', 'Detail Booking - Admin Bali Villa')

@section('content')

@php
    $code = '#' . str_pad($booking->id, 4, '0', STR_PAD_LEFT);
    $nights = abs($booking->number_of_nights);
    $statusLabels = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
@endphp

<a href="{{ route('admin.bookings') }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke booking
</a>

<!-- Header -->
<div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Booking {{ $code }}</p>
        <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">{{ $booking->villa_name }}</h1>
        <p class="mt-2 text-sm text-palm-900/65">{{ $booking->villa_location }}</p>
    </div>
    <x-status-badge :status="$booking->status" class="!px-4 !py-1.5 !text-sm" />
</div>

<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">

    <!-- Left -->
    <div class="space-y-6 lg:col-span-2">

        <!-- Customer -->
        <div class="card p-6">
            <h2 class="font-display text-xl font-semibold text-palm-900">Customer</h2>
            <div class="mt-5 flex items-center gap-4">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-palm-800 text-lg font-bold text-sand-100">{{ mb_strtoupper(mb_substr($booking->guest_name, 0, 1)) }}</span>
                <div class="min-w-0">
                    @if($booking->user)
                        <a href="{{ route('admin.user.show', $booking->user->id) }}" class="font-semibold text-palm-900 hover:underline">{{ $booking->guest_name }}</a>
                        <p class="mt-0.5 text-xs text-palm-900/55">Akun lama, terdaftar {{ $booking->user->created_at->format('d M Y') }}</p>
                    @else
                        <p class="break-words font-semibold text-palm-900">{{ $booking->guest_name }}</p>
                        <p class="mt-0.5 text-xs text-palm-900/55">Memesan tanpa akun</p>
                    @endif
                </div>
            </div>
            <dl class="mt-5 grid grid-cols-1 gap-4 border-t border-sand-100 pt-5 sm:grid-cols-2">
                <div>
                    <dt class="label">Email</dt>
                    <dd>
                        @if($booking->email)
                            <a href="mailto:{{ $booking->email }}" class="break-all text-sm font-semibold text-palm-800 hover:underline">{{ $booking->email }}</a>
                        @else
                            <span class="text-sm text-palm-900/50">Tidak ada</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="label">Kode pesanan</dt>
                    <dd class="select-all text-sm font-semibold tracking-widest text-palm-900">{{ $booking->code }}</dd>
                </div>
                @if($booking->user?->phone)
                    <div>
                        <dt class="label">Telepon</dt>
                        <dd><a href="tel:{{ $booking->user->phone }}" class="text-sm font-semibold text-palm-800 hover:underline">{{ $booking->user->phone }}</a></dd>
                    </div>
                @endif
            </dl>
        </div>

        <!-- Stay -->
        <div class="card overflow-hidden">
            <div class="grid grid-cols-3 divide-x divide-sand-200">
                <div class="p-6">
                    <p class="label !mb-2">Check-in</p>
                    <p class="font-display text-xl font-semibold text-palm-900 sm:text-2xl">{{ $booking->check_in_date->format('d M Y') }}</p>
                </div>
                <div class="p-6">
                    <p class="label !mb-2">Check-out</p>
                    <p class="font-display text-xl font-semibold text-palm-900 sm:text-2xl">{{ $booking->check_out_date->format('d M Y') }}</p>
                </div>
                <div class="p-6">
                    <p class="label !mb-2">Durasi</p>
                    <p class="font-display text-xl font-semibold text-palm-900 sm:text-2xl">{{ $nights }} malam</p>
                </div>
            </div>
            <dl class="grid grid-cols-1 divide-y divide-sand-100 border-t border-sand-100 text-sm sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/60">Jumlah tamu</dt><dd class="font-semibold text-palm-900">{{ $booking->number_of_guests }} orang</dd></div>
                <div class="flex justify-between px-6 py-4"><dt class="text-palm-900/60">Harga per malam</dt><dd class="font-semibold text-palm-900">Rp {{ number_format($booking->price_per_night, 0, ',', '.') }}</dd></div>
            </dl>
        </div>

        @if($booking->special_requests)
            <div class="card p-6">
                <h2 class="font-display text-xl font-semibold text-palm-900">Permintaan khusus</h2>
                <p class="mt-4 rounded-xl bg-sand-100 p-4 text-sm leading-relaxed text-palm-900">{{ $booking->special_requests }}</p>
            </div>
        @endif
    </div>

    <!-- Right -->
    <aside class="space-y-6">

        <!-- Price -->
        <div class="card p-6">
            <h2 class="font-display text-xl font-semibold text-palm-900">Ringkasan harga</h2>
            <div class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between text-palm-900/70">
                    <span>Rp {{ number_format($booking->price_per_night, 0, ',', '.') }} &times; {{ $nights }} malam</span>
                    <span class="font-semibold text-palm-900">Rp {{ number_format($nights * $booking->price_per_night, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-t border-sand-200 pt-3 text-base font-bold text-palm-900">
                    <span>Total</span>
                    <span>Rp {{ number_format(abs($booking->total_price), 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="card p-6"
             x-data="{ open: false, current: @js($booking->status), status: @js($booking->status), labels: @js($statusLabels), busy: false }">
            <h2 class="font-display text-xl font-semibold text-palm-900">Ubah status</h2>

            <form id="status-form" method="POST" action="{{ route('admin.booking.update-status', $booking->id) }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="label" for="status">Status booking</label>
                    <select id="status" name="status" x-model="status" class="field">
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="button" @click="open = true" :disabled="status === current || busy" class="btn-solid w-full">Simpan status</button>
            </form>

            <!-- Konfirmasi -->
            <template x-teleport="body">
                <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" role="dialog" aria-modal="true" @keydown.escape.window="open = false">
                    <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-palm-950/50 backdrop-blur-sm"></div>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         class="relative w-full max-w-md rounded-3xl bg-white p-7 shadow-lift">
                        <h3 class="font-display text-2xl font-semibold text-palm-900">Ubah status booking?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-palm-900/70">
                            Status akan berubah dari <strong x-text="labels[current]"></strong> menjadi <strong x-text="labels[status]"></strong>.
                        </p>
                        <p x-show="status === 'confirmed'" class="mt-3 rounded-xl bg-palm-50 p-3 text-sm text-palm-800">
                            Tamu akan menerima email bahwa pesanannya sudah diproses.
                        </p>
                        <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <button type="button" @click="open = false" class="btn-ghost !py-2.5">Batal</button>
                            <button type="button" @click="busy = true; open = false; document.getElementById('status-form').submit()" class="btn-solid !py-2.5">Ya, ubah status</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Meta -->
        <div class="rounded-2xl bg-sand-100 p-6 text-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Dibuat</p>
            <p class="mt-1 font-semibold text-palm-900">{{ $booking->created_at->format('d M Y H:i') }}</p>
            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-palm-900/55">Diperbarui</p>
            <p class="mt-1 font-semibold text-palm-900">{{ $booking->updated_at->format('d M Y H:i') }}</p>
        </div>
    </aside>
</div>

@endsection
