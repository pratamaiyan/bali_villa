@extends('layouts.app')

@section('title', 'Detail Booking - Bali Villa')

@section('content')

@php
    $checkIn = \Carbon\Carbon::parse($booking->check_in_date);
    $checkOut = \Carbon\Carbon::parse($booking->check_out_date);
    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';
@endphp

<section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">

    <a href="{{ route('booking.lookup') }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900" data-reveal="fade">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Cek pesanan lain
    </a>

    <!-- Header -->
    <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div data-reveal>
            <p class="eyebrow">Pesanan {{ $booking->code }}</p>
            <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900 sm:text-5xl">{{ $booking->villa_name }}</h1>
            <p class="mt-3 flex items-center gap-1.5 text-sm text-palm-900/65">
                <svg class="h-4 w-4 text-palm-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11zm0-8a3 3 0 100-6 3 3 0 000 6z"/></svg>
                {{ $booking->villa_location }}
            </p>
        </div>
        <x-status-badge :status="$booking->status" class="!px-4 !py-1.5 !text-sm" data-reveal="zoom" />
    </div>

    @if($booking->status === 'confirmed')
        <!-- Pemberitahuan: pesanan disetujui admin. Centangnya tergambar lalu berdenyut (layouts/_motion). -->
        <div class="mt-8 flex items-start gap-4 rounded-card border border-palm-200 bg-palm-50 p-6" role="status" data-reveal>
            <span class="relative flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-palm-800 text-white">
                <span class="absolute inset-0 rounded-full bg-palm-500 opacity-0" data-ping aria-hidden="true"></span>
                <svg class="relative h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" data-check-draw><path stroke-linecap="round" stroke-linejoin="round" pathLength="1" d="M5 13l4 4L19 7"/></svg>
            </span>
            <div class="min-w-0">
                <h2 class="font-display text-xl font-semibold text-palm-900">Pesanan Anda sudah diproses</h2>
                <p class="mt-1 text-sm leading-relaxed text-palm-900/70">Pesanan telah disetujui admin. Kami menantikan kedatangan Anda pada {{ $checkIn->copy()->locale('id')->translatedFormat('d F Y') }}.</p>
            </div>
        </div>
    @endif

    <!-- Kode pesanan -->
    <div class="relative isolate mt-8 flex flex-col gap-4 overflow-hidden rounded-card border border-clay-200 bg-clay-50 p-6 sm:flex-row sm:items-center sm:justify-between"
         x-data="{ copied: false }" data-reveal data-shine>
        <div class="min-w-0">
            <p class="label !mb-1.5">Kode pesanan Anda</p>
            <p class="select-all text-2xl font-bold tracking-widest text-palm-900">{{ $booking->code }}</p>
            <p class="mt-2 break-words text-sm text-palm-900/70">
                Simpan kode ini. Untuk membuka pesanan lagi, masukkan kode ini dan email
                <span class="font-semibold text-palm-900">{{ $booking->email }}</span> di menu Cek Pesanan.
            </p>
        </div>
        <button type="button" class="btn-ghost flex-shrink-0 !py-2.5"
                x-show="navigator.clipboard" x-cloak
                @click="navigator.clipboard.writeText('{{ $booking->code }}').then(() => { copied = true; window.bvAnimate && window.bvAnimate($el, 'pop'); setTimeout(() => copied = false, 2000) })">
            <span x-text="copied ? 'Tersalin' : 'Salin kode'">Salin kode</span>
        </button>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">

        <!-- Left -->
        <div class="space-y-6 lg:col-span-2">

            <!-- Dates -->
            <div class="card rounded-card grid grid-cols-2 divide-x divide-sand-200" data-reveal>
                <div class="p-6">
                    <p class="label !mb-2">Check-in</p>
                    <p class="font-display text-2xl font-semibold text-palm-900">{{ $checkIn->format('d M Y') }}</p>
                    <p class="mt-1 text-sm text-palm-900/55">{{ $checkIn->translatedFormat('l') }}</p>
                </div>
                <div class="p-6">
                    <p class="label !mb-2">Check-out</p>
                    <p class="font-display text-2xl font-semibold text-palm-900">{{ $checkOut->format('d M Y') }}</p>
                    <p class="mt-1 text-sm text-palm-900/55">{{ $checkOut->translatedFormat('l') }}</p>
                </div>
            </div>

            <!-- Details -->
            <div class="card rounded-card p-6" data-reveal>
                <h2 class="font-display text-xl font-semibold text-palm-900">Rincian menginap</h2>
                <dl class="mt-5 divide-y divide-sand-100 text-sm">
                    <div class="flex justify-between gap-4 py-3"><dt class="text-palm-900/60">Nama pemesan</dt><dd class="break-words text-right font-semibold text-palm-900">{{ $booking->guest_name }}</dd></div>
                    <div class="flex justify-between py-3"><dt class="text-palm-900/60">Jumlah tamu</dt><dd class="font-semibold text-palm-900">{{ $booking->number_of_guests }} orang</dd></div>
                    <div class="flex justify-between py-3"><dt class="text-palm-900/60">Durasi</dt><dd class="font-semibold text-palm-900">{{ abs($booking->number_of_nights) }} malam</dd></div>
                    <div class="flex justify-between py-3"><dt class="text-palm-900/60">Harga per malam</dt><dd class="font-semibold text-palm-900">Rp {{ number_format($booking->price_per_night, 0, ',', '.') }}</dd></div>
                </dl>
                @if($booking->special_requests)
                    <div class="mt-4 rounded-xl bg-sand-100 p-4">
                        <p class="label !mb-1.5">Permintaan khusus</p>
                        <p class="text-sm text-palm-900">{{ $booking->special_requests }}</p>
                    </div>
                @endif
            </div>

            <!-- Review -->
            @if($review)
                <div class="card rounded-card p-6" data-reveal>
                    <div class="flex items-start justify-between">
                        <h2 class="font-display text-xl font-semibold text-palm-900">Ulasan Anda</h2>
                        @if($booking->status === 'completed')
                            <a href="{{ route('review.edit', $booking) }}" class="text-sm font-semibold text-palm-800 hover:underline">Edit</a>
                        @endif
                    </div>
                    <div class="mt-4 flex items-center gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="h-5 w-5 {{ $i <= $review->rating ? 'text-clay-500' : 'text-sand-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="{{ $star }}"/></svg>
                        @endfor
                        <span class="ml-2 text-sm font-bold text-palm-900">{{ $review->rating }}/5</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-palm-900/80">{{ $review->comment ?? 'Tidak ada komentar' }}</p>
                    <p class="mt-3 text-xs text-palm-900/50">Dikirim {{ $review->created_at->format('d M Y H:i') }}</p>
                </div>
            @elseif($booking->status === 'completed')
                <div class="rounded-card border border-clay-200 bg-clay-50 p-6" data-reveal>
                    <h2 class="font-display text-xl font-semibold text-palm-900">Bagaimana pengalaman Anda?</h2>
                    <p class="mt-2 text-sm text-palm-900/70">Ulasan Anda tentang {{ $booking->villa_name }} membantu calon tamu lain memilih dengan yakin.</p>
                    <a href="{{ route('review.create', $booking) }}" class="btn-clay mt-5">Beri ulasan</a>
                </div>
            @endif
        </div>

        <!-- Right: Summary -->
        <aside>
            <div class="card rounded-card sticky top-24 p-6" data-reveal>
                <h2 class="font-display text-xl font-semibold text-palm-900">Ringkasan harga</h2>
                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between text-palm-900/70">
                        <span>Rp {{ number_format($booking->price_per_night, 0, ',', '.') }} &times; {{ abs($booking->number_of_nights) }} malam</span>
                        <span class="font-semibold text-palm-900">Rp {{ number_format(abs($booking->total_price), 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-sand-200 pt-3 text-lg font-bold text-palm-900">
                        <span>Total</span>
                        <span>Rp {{ number_format(abs($booking->total_price), 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-6 space-y-1.5 border-t border-sand-100 pt-5 text-xs text-palm-900/60">
                    <p>Kode pesanan: <span class="font-semibold text-palm-900">{{ $booking->code }}</span></p>
                    <p>Dibuat: <span class="font-semibold text-palm-900">{{ $booking->created_at->format('d M Y H:i') }}</span></p>
                </div>

                <div class="mt-6 space-y-3">
                    @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                        <form method="POST" action="{{ route('booking.cancel', $booking) }}" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                            @csrf
                            <button type="submit" class="btn-danger w-full">Batalkan booking</button>
                        </form>
                    @endif
                    <a href="{{ route('villas.index') }}" class="btn-ghost w-full">Lihat villa lain</a>
                </div>
            </div>
        </aside>
    </div>
</section>

@endsection
