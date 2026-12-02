@php
    $isEdit = isset($review);
    $currentRating = (int) old('rating', $isEdit ? $review->rating : 0);
    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';
@endphp

<section class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">

    <a href="{{ route('booking.show', $booking) }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900" data-reveal="fade">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke pesanan
    </a>

    <h1 class="mt-6 font-display text-5xl font-medium leading-none text-palm-950 sm:text-6xl" data-reveal="mist">{{ $isEdit ? 'Edit ulasan' : 'Beri ulasan' }}</h1>
    <p class="mt-4 text-[15px] leading-relaxed text-palm-900/70" data-reveal>
        {{ $isEdit ? 'Perbarui penilaian Anda untuk ' : 'Bagikan pengalaman Anda menginap di ' }}{{ $villa->name }}.
    </p>

    <!-- Villa -->
    <div class="mt-8 flex items-center gap-5 border-y border-sand-200 py-4" data-reveal>
        <img src="{{ $villa->photoUrl(320) }}" alt="{{ $villa->name }}" decoding="async" class="aspect-[3/2] w-28 flex-shrink-0 rounded-card object-cover">
        <div class="min-w-0">
            <h3 class="truncate font-display text-2xl font-medium text-palm-950">{{ $villa->name }}</h3>
            <p class="text-sm text-palm-900/60">{{ $villa->location }}</p>
            <p class="mt-0.5 text-sm text-palm-900/60">Rp {{ number_format($villa->price_per_night, 0, ',', '.') }} / malam</p>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ $isEdit ? route('review.update', $booking) : route('review.store', $booking) }}"
          class="mt-8 space-y-8 rounded-card border border-sand-200 bg-white p-6 sm:p-8" x-data="{ rating: {{ $currentRating }}, hover: 0, busy: false }"
          @submit="busy = true" @pageshow.window="busy = false" data-reveal>
        @csrf

        <div>
            <p class="input-label" id="rating-label">Rating</p>
            {{-- Warna bintang lewat atribut data-on, bukan class: perubahan class membuat Tailwind CDN memindai
                 ulang halaman di setiap gerakan mouse. Saat rating dipilih, bintang sampai pilihan itu meloncat
                 bergiliran (window.bvAnimate di layouts/_motion). --}}
            <div class="mt-2 flex items-center gap-1" role="radiogroup" aria-labelledby="rating-label" @mouseleave="hover = 0">
                @for($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer p-0.5" @mouseenter="hover = {{ $i }}">
                        <input type="radio" name="rating" value="{{ $i }}" class="sr-only" x-model.number="rating" @checked($currentRating === $i)
                               @change="window.bvAnimate && $el.closest('form').querySelectorAll('[data-star]').forEach((star, k) => k < {{ $i }} && window.bvAnimate(star, 'star', k * 50))">
                        <svg class="h-10 w-10 text-sand-300 transition duration-150 hover:scale-110 data-[on]:text-clay-500" data-star
                             @if($currentRating >= $i) data-on @endif
                             :data-on="(hover || rating) >= {{ $i }}"
                             fill="currentColor" viewBox="0 0 20 20"><path d="{{ $star }}"/></svg>
                    </label>
                @endfor
                <span class="ml-3 text-sm font-semibold text-palm-900" x-show="rating" x-transition.opacity x-text="rating + ' / 5'"></span>
            </div>
            @error('rating')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="input-label" for="comment">Komentar <span class="font-normal normal-case tracking-normal text-palm-900/45">(opsional)</span></label>
            <textarea id="comment" name="comment" rows="5" class="input @error('comment') !border-red-400 @enderror"
                      placeholder="Ceritakan pengalaman Anda menginap di villa ini...">{{ old('comment', $isEdit ? $review->comment : '') }}</textarea>
            @error('comment')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" :disabled="busy" class="btn-ink flex-1">
                <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                {{ $isEdit ? 'Simpan perubahan' : 'Kirim ulasan' }}
            </button>
            <a href="{{ route('booking.show', $booking) }}" class="btn-line flex-1">Batal</a>
        </div>
    </form>
</section>
