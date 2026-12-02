{{-- Kartu villa gaya landing (branch landing-baru): dipakai di beranda (deretan "Villa pilihan"), daftar villa,
     dan "Villa lainnya" di halaman detail. Kelas tambahan (lebar, snap) bisa diberikan lewat atribut. --}}
@props(['villa'])
@php
    $rated = $villa->review_count > 0 && (float) $villa->rating > 0;
    $area = preg_replace('/,\s*Bali$/i', '', trim((string) $villa->location));
    $url = route('villa.detail', $villa->id);
    // Foto seukuran kartu, bukan foto asli (bisa ribuan piksel); lihat Villa::photoUrl()
    $photoSrcset = $villa->photoSrcset([480, 800, 1200]);
@endphp
<article {{ $attributes->merge(['class' => 'relative flex flex-col rounded-[20px] border border-sand-200 bg-white p-3']) }}>
    {{-- data-villa-photo: foto ini berpindah ke halaman detail saat transisi (layouts/_page-transition).
         Tautan foto disembunyikan dari pembaca layar dan tab; tautan utamanya tombol "Lihat villa". --}}
    <a href="{{ $url }}" class="relative block aspect-[4/3] overflow-hidden rounded-2xl bg-sand-200" data-villa-photo="{{ $villa->id }}" tabindex="-1" aria-hidden="true">
        @if($villa->image_url)
            <img src="{{ $villa->photoUrl(800) }}" @if($photoSrcset) srcset="{{ $photoSrcset }}" sizes="(min-width: 1024px) 380px, (min-width: 640px) 50vw, 100vw" @endif
                 alt="" loading="lazy" decoding="async" class="h-full w-full object-cover">
        @else
            <span class="flex h-full w-full items-center justify-center text-palm-900/30">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10"/></svg>
            </span>
        @endif
    </a>
    @if($rated)
        {{-- Di luar tautan foto (yang disembunyikan dari pembaca layar), agar rating tetap terbaca --}}
        <span class="pointer-events-none absolute left-6 top-6 rounded-full bg-palm-950/80 px-3 py-1 text-xs font-semibold text-white backdrop-blur">Rating {{ number_format((float) $villa->rating, 1) }}</span>
    @endif
    <div class="flex flex-1 flex-col px-2 pb-2 pt-4">
        {{-- Tanpa ikon bintang (permintaan pengguna): angka rating ada di lencana foto, di sini jumlah ulasannya.
             Villa tanpa ulasan tidak diberi angka 0.0 yang menyesatkan. --}}
        <p class="text-xs text-palm-900/50">{{ $rated ? $villa->review_count.' ulasan' : 'Belum ada ulasan' }}</p>
        <h3 class="mt-2 truncate text-base font-semibold uppercase tracking-wide text-palm-950">{{ $villa->name }}</h3>
        <p class="mt-1 text-xs text-palm-900/55">{{ $area }} · {{ $villa->bedrooms ?? 0 }} kamar tidur · {{ $villa->capacity ?? 0 }} tamu</p>
        <div class="mt-auto pt-4">
            <div class="flex items-center justify-between gap-3 border-t border-sand-200 pt-4">
                <p class="text-xs text-palm-900/55">
                    Mulai
                    <span class="block text-base font-semibold text-palm-950"><span data-price>Rp {{ number_format((float) ($villa->price_per_night ?? 0), 0, ',', '.') }}</span><span class="text-xs font-normal text-palm-900/55"> / malam</span></span>
                </p>
                <a href="{{ $url }}" class="inline-flex flex-shrink-0 items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2">
                    Lihat villa<span class="sr-only"> {{ $villa->name }}</span>
                </a>
            </div>
        </div>
    </div>
</article>
