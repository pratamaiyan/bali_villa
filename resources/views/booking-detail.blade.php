@extends('layouts.app')

@section('title', 'Detail Pesanan - Bali Villa')

@section('content')

@php
    $checkIn = \Carbon\Carbon::parse($booking->check_in_date);
    $checkOut = \Carbon\Carbon::parse($booking->check_out_date);
    $rupiah = fn ($n) => 'Rp '.number_format(abs((float) $n), 0, ',', '.');
    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';
@endphp

<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">

    <a href="{{ route('booking.lookup') }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900" data-reveal="fade">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Cek pesanan lain
    </a>

    <!-- Judul -->
    <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div data-reveal>
            <p class="kicker">Pesanan {{ $booking->code }}</p>
            <h1 class="mt-4 font-display text-4xl font-medium leading-[1.05] text-palm-950 sm:text-6xl">{{ $booking->villa_name }}</h1>
            <p class="mt-3 text-sm text-palm-900/65">{{ $booking->villa_location }}</p>
        </div>
        <x-status-badge :status="$booking->status" class="self-start !px-4 !py-1.5 !text-sm sm:self-auto" data-reveal="zoom" />
    </div>

    @if($booking->status === 'confirmed')
        <!-- Pemberitahuan: pesanan disetujui admin. Centangnya tergambar lalu berdenyut (layouts/_motion). -->
        <div class="mt-10 flex items-start gap-4 rounded-card border border-palm-200 bg-palm-50 p-6" role="status" data-reveal>
            <span class="relative flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-palm-800 text-white">
                <span class="absolute inset-0 rounded-full bg-palm-500 opacity-0" data-ping aria-hidden="true"></span>
                <svg class="relative h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" data-check-draw><path stroke-linecap="round" stroke-linejoin="round" pathLength="1" d="M5 13l4 4L19 7"/></svg>
            </span>
            <div class="min-w-0">
                <h2 class="font-display text-2xl font-medium text-palm-950">Pesanan Anda sudah diproses</h2>
                <p class="mt-1 text-sm leading-relaxed text-palm-900/70">Pesanan telah disetujui admin. Kami menantikan kedatangan Anda pada {{ $checkIn->copy()->locale('id')->translatedFormat('d F Y') }}.</p>
            </div>
        </div>
    @endif

    <!-- Kode pesanan: satu-satunya kunci tamu untuk membuka pesanan ini lagi -->
    <div class="relative isolate mt-6 flex flex-col gap-5 overflow-hidden rounded-card border border-clay-200 bg-clay-50 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8"
         x-data="{ copied: false }" data-reveal data-shine>
        <div class="min-w-0">
            <p class="input-label !mb-1.5">Kode pesanan Anda</p>
            <p class="select-all font-display text-3xl font-semibold tracking-[0.12em] text-palm-950">{{ $booking->code }}</p>
            <p class="mt-2 max-w-xl break-words text-sm leading-relaxed text-palm-900/70">
                Simpan kode ini. Untuk membuka pesanan lagi, masukkan kode ini dan email
                <span class="font-semibold text-palm-950">{{ $booking->email }}</span> di menu Cek Pesanan.
            </p>
        </div>
        <button type="button" class="btn-line flex-shrink-0 bg-white/60 !py-3"
                x-show="navigator.clipboard" x-cloak
                @click="navigator.clipboard.writeText('{{ $booking->code }}').then(() => { copied = true; window.bvAnimate && window.bvAnimate($el, 'pop'); setTimeout(() => copied = false, 2000) })">
            <span x-text="copied ? 'Tersalin' : 'Salin kode'">Salin kode</span>
        </button>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-10">

        <!-- Kiri -->
        <div class="space-y-12 lg:col-span-2">

            <!-- Tanggal -->
            <dl class="grid grid-cols-2 border-y border-sand-200" data-reveal>
                @foreach([['Check-in', $checkIn], ['Check-out', $checkOut]] as [$label, $date])
                    <div @class(['py-6', 'border-l border-sand-200 pl-6' => ! $loop->first])>
                        <dt class="text-xs text-palm-900/55">{{ $label }}</dt>
                        <dd class="mt-1 font-display text-3xl font-medium text-palm-950">{{ $date->copy()->locale('id')->translatedFormat('d M Y') }}</dd>
                        <dd class="mt-0.5 text-sm text-palm-900/55">{{ $date->copy()->locale('id')->translatedFormat('l') }}</dd>
                    </div>
                @endforeach
            </dl>

            <!-- Rincian -->
            <div data-reveal>
                <h2 class="font-display text-3xl font-medium text-palm-950">Rincian menginap</h2>
                <dl class="mt-5 border-t border-sand-200 text-[15px]">
                    <div class="flex justify-between gap-4 border-b border-sand-200 py-3.5"><dt class="text-palm-900/60">Nama pemesan</dt><dd class="break-words text-right font-semibold text-palm-950">{{ $booking->guest_name }}</dd></div>
                    <div class="flex justify-between gap-4 border-b border-sand-200 py-3.5"><dt class="text-palm-900/60">Jumlah tamu</dt><dd class="font-semibold text-palm-950">{{ $booking->number_of_guests }} orang</dd></div>
                    <div class="flex justify-between gap-4 border-b border-sand-200 py-3.5"><dt class="text-palm-900/60">Durasi</dt><dd class="font-semibold text-palm-950">{{ abs($booking->number_of_nights) }} malam</dd></div>
                    <div class="flex justify-between gap-4 border-b border-sand-200 py-3.5"><dt class="text-palm-900/60">Harga per malam</dt><dd class="font-semibold text-palm-950">{{ $rupiah($booking->price_per_night) }}</dd></div>
                </dl>
                @if($booking->special_requests)
                    <div class="mt-6">
                        <p class="input-label !mb-1.5">Permintaan khusus</p>
                        <p class="text-[15px] leading-relaxed text-palm-900">{{ $booking->special_requests }}</p>
                    </div>
                @endif
            </div>

            <!-- Ulasan -->
            @if($review)
                <div class="border-t border-sand-200 pt-8" data-reveal>
                    <div class="flex items-start justify-between gap-4">
                        <h2 class="font-display text-3xl font-medium text-palm-950">Ulasan Anda</h2>
                        @if($booking->status === 'completed')
                            <a href="{{ route('review.edit', $booking) }}" class="py-1 text-sm font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">Edit ulasan</a>
                        @endif
                    </div>
                    <div class="mt-4 flex items-center gap-1" aria-label="Rating {{ $review->rating }} dari 5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="h-5 w-5 {{ $i <= $review->rating ? 'text-clay-500' : 'text-sand-300' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
                        @endfor
                        <span class="ml-2 text-sm font-semibold text-palm-950">{{ $review->rating }}/5</span>
                    </div>
                    <p class="mt-3 max-w-2xl text-[15px] leading-relaxed text-palm-900/80">{{ $review->comment ?? 'Tidak ada komentar' }}</p>
                    <p class="mt-3 text-xs text-palm-900/50">Dikirim {{ $review->created_at->locale('id')->translatedFormat('d M Y, H.i') }}</p>
                </div>
            @elseif($booking->status === 'completed')
                <div class="border-t border-sand-200 pt-8" data-reveal>
                    <h2 class="font-display text-3xl font-medium text-palm-950">Bagaimana pengalaman Anda?</h2>
                    <p class="mt-2 max-w-xl text-[15px] leading-relaxed text-palm-900/70">Ulasan Anda tentang {{ $booking->villa_name }} membantu calon tamu lain memilih dengan yakin.</p>
                    <a href="{{ route('review.create', $booking) }}" class="btn-ink mt-6">Beri ulasan</a>
                </div>
            @endif
        </div>

        <!-- Kanan: ringkasan harga dan tindakan -->
        <aside>
            <div class="sticky top-24 rounded-card border border-sand-200 bg-white p-6" data-reveal>
                <h2 class="font-display text-2xl font-medium text-palm-950">Ringkasan harga</h2>
                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-3 text-palm-900/70">
                        <span>{{ $rupiah($booking->price_per_night) }} &times; {{ abs($booking->number_of_nights) }} malam</span>
                        <span class="font-semibold text-palm-950">{{ $rupiah($booking->total_price) }}</span>
                    </div>
                    <div class="flex items-baseline justify-between border-t border-sand-200 pt-3 text-palm-950">
                        <span class="font-semibold">Total</span>
                        <span class="font-display text-2xl font-semibold">{{ $rupiah($booking->total_price) }}</span>
                    </div>
                </div>

                <div class="mt-6 space-y-1.5 border-t border-sand-200 pt-5 text-xs text-palm-900/60">
                    <p>Kode pesanan: <span class="font-semibold text-palm-950">{{ $booking->code }}</span></p>
                    <p>Dibuat: <span class="font-semibold text-palm-950">{{ $booking->created_at->locale('id')->translatedFormat('d M Y, H.i') }}</span></p>
                </div>

                <div class="mt-6 space-y-3">
                    @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                        <form method="POST" action="{{ route('booking.cancel', $booking) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            <button type="submit" class="btn-line-danger w-full">Batalkan pesanan</button>
                        </form>
                    @endif
                    <a href="{{ route('villas.index') }}" class="btn-line w-full">Lihat villa lain</a>
                </div>
            </div>
        </aside>
    </div>
</section>

@endsection
