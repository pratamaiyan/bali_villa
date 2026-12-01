{{-- Kartu villa gaya landing (branch landing-baru): dipakai di beranda (deretan "Villa pilihan"), daftar villa,
     dan "Villa lainnya" di halaman detail. Kelas tambahan (lebar, snap) bisa diberikan lewat atribut. --}}
@props(['villa'])
@php
    $rated = $villa->review_count > 0 && (float) $villa->rating > 0;
    $area = preg_replace('/,\s*Bali$/i', '', trim((string) $villa->location));
    $url = route('villa.detail', $villa->id);
    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';
@endphp
<article {{ $attributes->merge(['class' => 'relative flex flex-col rounded-[20px] border border-sand-200 bg-white p-3']) }}>
    {{-- data-villa-photo: foto ini berpindah ke halaman detail saat transisi (layouts/_page-transition).
         Tautan foto disembunyikan dari pembaca layar dan tab; tautan utamanya tombol "Lihat villa". --}}
    <a href="{{ $url }}" class="relative block aspect-[4/3] overflow-hidden rounded-2xl bg-sand-200" data-villa-photo="{{ $villa->id }}" tabindex="-1" aria-hidden="true">
        @if($villa->image_url)
            <img src="{{ $villa->image_url }}" alt="" loading="lazy" class="h-full w-full object-cover">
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
        @if($rated)
            <div class="flex gap-0.5" aria-hidden="true">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="h-3.5 w-3.5 {{ $i <= round((float) $villa->rating) ? 'text-clay-500' : 'text-sand-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="{{ $star }}"/></svg>
                @endfor
            </div>
        @else
            {{-- Villa tanpa ulasan tidak diberi angka 0.0 yang menyesatkan --}}
            <p class="text-xs text-palm-900/50">Belum ada ulasan</p>
        @endif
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
