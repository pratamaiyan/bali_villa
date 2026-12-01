@extends('layouts.app')

@section('title', $villa->name . ' - Bali Villa')

@section('content')

@php
    // Rules bisa berupa array, JSON string, atau teks biasa (fasilitas: Villa::amenityList()).
    $toList = function ($value, string $splitPattern) {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value)));
        }
        if (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }
            return array_values(array_filter(array_map('trim', preg_split($splitPattern, $value))));
        }
        return [];
    };

    $amenities = $villa->amenityList();
    $rules = $toList($villa->rules, '/[\r\n]+/');
    $policy = trim((string) $villa->cancellation_policy);

    $star = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z';

    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $reviewTotal = $reviews->count();
    $hasRating = $reviewTotal > 0;
    $distribution = collect(range(5, 1))->mapWithKeys(fn ($s) => [$s => $reviews->where('rating', $s)->count()]);

    $sections = array_filter([
        'tentang' => 'Tentang',
        'fasilitas' => count($amenities) ? 'Fasilitas' : null,
        'peraturan' => (count($rules) || $policy !== '') ? 'Peraturan' : null,
        'ulasan' => 'Ulasan',
    ]);
@endphp

@php
    // Gaya landing (branch landing-baru): kartu membulat, judul Manrope tipis-tebal, tombol kapsul
    $field = 'w-full rounded-xl border border-palm-900/15 bg-white px-4 py-3 text-sm text-palm-950 placeholder-palm-900/35 transition focus:border-palm-700 focus:outline-none focus:ring-4 focus:ring-palm-500/10';
    $fieldLabel = 'mb-1.5 block text-xs font-semibold text-palm-950';
    $heading = 'text-2xl font-light tracking-tight text-palm-950 sm:text-3xl';

    // Harga ringkas untuk kartu fakta di HP (kolomnya sempit): hanya bila nilainya tetap persis
    // (850.000 -> Rp 850 rb, 1.250.000 -> Rp 1,25 jt); selain itu harga ditulis lengkap.
    $price = (float) $villa->price_per_night;
    $compactPrice = match (true) {
        fmod($price, 1000) != 0 => null,
        $price < 1000000 => 'Rp '.intdiv((int) $price, 1000).' rb',
        (int) $price % 10000 === 0 => 'Rp '.rtrim(rtrim(number_format($price / 1000000, 2, ',', '.'), '0'), ',').' jt',
        default => null,
    };
@endphp

<section class="mx-auto max-w-7xl px-4 pb-28 pt-6 sm:px-6 lg:px-8 lg:pb-16">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-palm-900/60" data-reveal="fade">
        <a href="{{ route('home') }}" class="transition hover:text-palm-900">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('villas.index') }}" class="transition hover:text-palm-900">Villa</a>
        <span aria-hidden="true">/</span>
        <span class="truncate font-medium text-palm-900">{{ $villa->name }}</span>
    </nav>

    <!-- Foto utama -->
    <div class="relative mt-5 overflow-hidden rounded-[28px] bg-palm-900" data-villa-photo="{{ $villa->id }}">
        {{-- Ken burns lembut: mulai dari zoom kartu yang disorot, lalu mengendap (lihat layouts/_motion) --}}
        <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}"
             class="h-[22rem] w-full object-cover sm:h-[30rem] lg:h-[34rem]"
             onerror="this.style.display='none'" data-kenburns="soft">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-palm-950/80 via-palm-950/15 to-transparent"></div>

        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8 lg:p-10">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-white/85 px-3 py-1 text-xs font-semibold text-palm-950 backdrop-blur">{{ $villa->location }}</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/85 px-3 py-1 text-xs font-semibold text-palm-950 backdrop-blur">
                    @if($hasRating)
                        <svg class="h-3.5 w-3.5 text-clay-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
                        <span class="sr-only">Rating</span>
                        {{ number_format($villa->rating, 1) }} dari {{ $villa->review_count }} ulasan
                    @else
                        Belum ada ulasan
                    @endif
                </span>
            </div>
            <h1 class="mt-4 max-w-4xl text-3xl font-bold uppercase leading-[1.05] tracking-tight text-white [text-wrap:balance] sm:text-5xl">{{ $villa->name }}</h1>
        </div>
    </div>

    <!-- Fakta: kartu angka seperti di beranda -->
    <dl class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach([
            [$villa->bedrooms, 'Kamar tidur', 'bedroom', null],
            [$villa->bathrooms, 'Kamar mandi', 'bath', null],
            [$villa->capacity, 'Tamu maksimal', 'group', null],
            [$rupiah($villa->price_per_night), 'Per malam', 'wallet', $compactPrice],
        ] as [$value, $label, $iconName, $compact])
            <div class="flex items-center gap-2.5 rounded-[20px] border border-sand-200 bg-white p-2.5 sm:gap-4 sm:p-3 sm:pr-5" data-reveal>
                <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-2xl bg-sand-100 sm:h-14 sm:w-14">
                    <x-icon :name="$iconName" class="h-5 w-5 sm:h-6 sm:w-6" />
                </span>
                <div class="min-w-0">
                    <dt class="text-xs text-palm-900/55">{{ $label }}</dt>
                    <dd class="break-words text-lg font-semibold leading-tight text-palm-950 sm:text-2xl">
                        @if($compact)
                            <span class="sm:hidden">{{ $compact }}</span><span class="hidden sm:inline">{{ $value }}</span>
                        @else
                            {{ $value }}
                        @endif
                    </dd>
                </div>
            </div>
        @endforeach
    </dl>

    <!-- Tab bagian: kapsul gelap bergeser ke bagian yang sedang dibaca (skrip di akhir halaman) -->
    <div class="sticky top-[72px] z-30 -mx-4 mt-8 bg-sand-50/90 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
        <div class="relative flex w-fit max-w-full gap-1 overflow-x-auto rounded-full border border-sand-200 bg-white p-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" data-tabs>
            @foreach($sections as $id => $label)
                <a href="#{{ $id }}" data-tab="{{ $id }}" class="relative z-10 whitespace-nowrap rounded-full px-3 py-2 text-sm font-semibold sm:px-4 text-palm-900/65 transition-colors hover:text-palm-950 aria-[current=true]:text-white">{{ $label }}</a>
            @endforeach
            <span data-tab-indicator aria-hidden="true"
                  class="pointer-events-none absolute bottom-1 left-0 top-1 w-0 rounded-full bg-palm-950 opacity-0 transition-[transform,width,opacity] duration-500 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none"></span>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-10">

        <!-- Main Content -->
        <div class="min-w-0 space-y-14 lg:col-span-2" data-tab-content>

            <!-- Deskripsi -->
            <div id="tentang" class="scroll-mt-40">
                <h2 class="{{ $heading }}" data-reveal="mist">Tentang <span class="font-semibold">villa ini</span></h2>
                <p class="mt-5 max-w-2xl whitespace-pre-line text-base leading-8 text-palm-900/75" data-reveal>{{ $villa->description }}</p>
            </div>

            <!-- Fasilitas: pil berikon -->
            @if(count($amenities))
            <div id="fasilitas" class="scroll-mt-40">
                <h2 class="{{ $heading }}" data-reveal="mist"><span class="font-semibold">Fasilitas</span></h2>
                <ul role="list" class="mt-5 flex flex-wrap gap-2.5" data-reveal>
                    @foreach($amenities as $amenity)
                        @php $amenityIcon = App\Models\Villa::amenityIcon($amenity); @endphp
                        <li class="inline-flex items-center gap-2.5 rounded-full border border-sand-200 bg-white py-2 pl-3 pr-4 text-sm text-palm-900">
                            @if($amenityIcon)
                                <x-icon :name="$amenityIcon" class="h-5 w-5 !opacity-75" />
                            @else
                                <svg class="h-5 w-5 flex-shrink-0 text-palm-900/60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            @endif
                            {{ $amenity }}
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Peraturan & kebijakan -->
            @if(count($rules) || $policy !== '')
            <div id="peraturan" class="scroll-mt-40">
                <h2 class="{{ $heading }}" data-reveal="mist">Sebelum <span class="font-semibold">Anda menginap</span></h2>
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @if(count($rules))
                        <div class="rounded-[20px] border border-sand-200 bg-white p-6 {{ $policy === '' ? 'sm:col-span-2' : '' }}" data-reveal>
                            <h3 class="flex items-center gap-2.5 font-semibold text-palm-950"><x-icon name="file" class="h-5 w-5" /> Peraturan villa</h3>
                            <ul class="mt-4 space-y-3 text-sm leading-relaxed text-palm-900/75">
                                @foreach($rules as $rule)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-2 h-1.5 w-1.5 flex-shrink-0 rounded-full bg-clay-500" aria-hidden="true"></span>
                                        <span>{{ $rule }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($policy !== '')
                        <div class="rounded-[20px] border border-sand-200 bg-white p-6 {{ count($rules) ? '' : 'sm:col-span-2' }}" data-reveal>
                            <h3 class="flex items-center gap-2.5 font-semibold text-palm-950"><x-icon name="cancel-event" class="h-5 w-5" /> Kebijakan pembatalan</h3>
                            <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-palm-900/75">{{ $policy }}</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Ulasan -->
            <div id="ulasan" class="scroll-mt-40">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <h2 class="{{ $heading }}" data-reveal="mist">Kata <span class="font-semibold">para tamu</span></h2>
                    <a href="{{ route('booking.lookup') }}" class="py-1 text-sm font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800" data-reveal="fade">Sudah menginap? Tulis ulasan lewat Cek Pesanan</a>
                </div>

                @if($hasRating)
                    <div class="mt-5 grid gap-6 rounded-[20px] border border-sand-200 bg-white p-6 sm:grid-cols-[auto,1fr] sm:items-center sm:gap-10" data-reveal>
                        <div class="sm:px-4 sm:text-center">
                            <p class="text-6xl font-semibold leading-none tracking-tight text-palm-950">{{ number_format($villa->rating, 1) }}</p>
                            <div class="mt-3 flex gap-0.5 sm:justify-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="h-4 w-4 {{ $i <= round($villa->rating) ? 'text-clay-500' : 'text-sand-300' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
                                @endfor
                            </div>
                            <p class="mt-2 text-xs text-palm-900/55">{{ $reviewTotal }} ulasan</p>
                        </div>
                        <div class="space-y-2">
                            @foreach($distribution as $score => $count)
                                <div class="flex items-center gap-3 text-xs text-palm-900/70">
                                    <span class="w-3 text-right font-semibold text-palm-950">{{ $score }}</span>
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-sand-100">
                                        <div class="h-full rounded-full bg-clay-400" data-bar style="width: {{ round($count / $reviewTotal * 100) }}%; --bar-i: {{ $loop->index }}"></div>
                                    </div>
                                    <span class="w-6 text-right tabular-nums">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 space-y-4">
                        @foreach($reviews as $review)
                            @php $reviewer = $review->user?->name ?? $review->booking?->name ?? 'Tamu'; @endphp
                            <article class="rounded-[20px] border border-sand-200 bg-white p-5 sm:p-6" data-reveal>
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-palm-100 text-sm font-semibold text-palm-800" aria-hidden="true">{{ strtoupper(mb_substr($reviewer, 0, 1)) }}</span>
                                        <div>
                                            <p class="text-sm font-semibold text-palm-950">{{ $reviewer }}</p>
                                            <p class="text-xs text-palm-900/50">{{ $review->created_at->locale('id')->translatedFormat('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-0.5" aria-label="Rating {{ $review->rating }} dari 5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-clay-500' : 'text-sand-300' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $star }}"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                @if($review->comment)
                                    <p class="mt-4 text-sm leading-relaxed text-palm-900/80">{{ $review->comment }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="mt-5 rounded-[20px] border border-dashed border-sand-300 bg-white/70 p-10 text-center" data-reveal>
                        <p class="text-lg font-semibold text-palm-950">Belum ada ulasan</p>
                        <p class="mt-1 text-sm text-palm-900/60">Tamu yang sudah menginap bisa menulis ulasan lewat Cek Pesanan.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Booking Card -->
        <aside id="booking" class="scroll-mt-40">
            <div class="sticky top-36 rounded-[24px] border border-sand-200 bg-white shadow-soft" data-reveal>
                <div class="px-6 pb-2 pt-6">
                    <p class="text-xs text-palm-900/55">Harga per malam</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-palm-950">{{ $rupiah($villa->price_per_night) }}</p>
                </div>

                <form method="POST" action="{{ route('booking.store') }}" class="space-y-4 p-6"
                      x-data="{ busy: false }" @submit="busy = true" @pageshow.window="busy = false">
                    @csrf

                    <input type="hidden" name="villa_id" value="{{ $villa->id }}">
                    @error('villa_id')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                    <div>
                        <label class="{{ $fieldLabel }}" for="name">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name"
                               placeholder="Nama Anda" class="{{ $field }} @error('name') !border-red-400 @enderror" required>
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="{{ $fieldLabel }}" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email"
                               placeholder="nama@email.com" class="{{ $field }} @error('email') !border-red-400 @enderror" required>
                        <p class="mt-1 text-xs text-palm-900/50">Tidak perlu akun. Email dipakai untuk mengecek pesanan Anda.</p>
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="{{ $fieldLabel }}" for="check_in_date">Check-in</label>
                            <input id="check_in_date" type="date" name="check_in_date" value="{{ old('check_in_date') }}" min="{{ date('Y-m-d') }}"
                                   class="{{ $field }} !px-3 @error('check_in_date') !border-red-400 @enderror" required>
                            @error('check_in_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $fieldLabel }}" for="check_out_date">Check-out</label>
                            <input id="check_out_date" type="date" name="check_out_date" value="{{ old('check_out_date') }}" min="{{ date('Y-m-d') }}"
                                   class="{{ $field }} !px-3 @error('check_out_date') !border-red-400 @enderror" required>
                            @error('check_out_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="{{ $fieldLabel }}" for="number_of_guests">Jumlah tamu</label>
                        <select id="number_of_guests" name="number_of_guests" class="{{ $field }} @error('number_of_guests') !border-red-400 @enderror" required>
                            <option value="">Pilih jumlah</option>
                            @for($i = 1; $i <= max((int) $villa->capacity, 1); $i++)
                                <option value="{{ $i }}" @selected(old('number_of_guests') == $i)>{{ $i }} tamu</option>
                            @endfor
                        </select>
                        @error('number_of_guests')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="{{ $fieldLabel }}" for="special_requests">Permintaan khusus <span class="font-normal text-palm-900/45">(opsional)</span></label>
                        <textarea id="special_requests" name="special_requests" rows="2" class="{{ $field }} @error('special_requests') !border-red-400 @enderror"
                                  placeholder="Contoh: butuh baby crib, late check-in...">{{ old('special_requests') }}</textarea>
                        @error('special_requests')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2 rounded-2xl bg-sand-100 p-4 text-sm">
                        <div class="flex justify-between gap-3 text-palm-900/75">
                            <span>{{ $rupiah($villa->price_per_night) }} &times; <span id="nights">0</span> malam</span>
                            <span id="subtotal" class="font-semibold text-palm-950">Rp 0</span>
                        </div>
                        <div class="flex justify-between border-t border-sand-300 pt-2 text-base font-bold text-palm-950">
                            <span>Total</span>
                            <span id="totalPrice" class="origin-right">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" :disabled="busy" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-palm-950 py-4 text-sm font-semibold text-sand-50 transition hover:bg-black focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60">
                        <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                        <span x-text="busy ? 'Memproses...' : 'Pesan sekarang'">Pesan sekarang</span>
                    </button>
                    <p class="text-center text-xs text-palm-900/50">Setelah memesan, Anda mendapat kode untuk melihat atau membatalkan pesanan.</p>
                </form>
            </div>
        </aside>
    </div>

    <!-- Villa lainnya -->
    @if($related->count())
    <div class="mt-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="{{ $heading }}" data-reveal="mist">Villa <span class="font-semibold">lainnya</span></h2>
            <a href="{{ route('villas.index') }}" class="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900" data-reveal="fade">Lihat semua villa</a>
        </div>

        {{-- Kartu yang sama dengan beranda dan daftar villa (components/villa-card) --}}
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($related as $other)
                <x-villa-card :villa="$other" data-reveal />
            @endforeach
        </div>
    </div>
    @endif
</section>

<!-- Bar pesan (mobile). Turun dari layar selama form pesan terlihat, agar tidak menutupi tombolnya. -->
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-sand-200 bg-white/95 px-4 py-3 shadow-lift backdrop-blur transition-transform duration-500 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none data-[hidden]:translate-y-[120%] lg:hidden"
     data-booking-bar data-slide-up>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
        <div>
            <p class="text-[11px] text-palm-900/55">Mulai dari</p>
            <p class="text-lg font-semibold leading-tight text-palm-950">{{ $rupiah($villa->price_per_night) }}<span class="text-xs font-normal text-palm-900/55"> / malam</span></p>
        </div>
        <a href="#booking" class="inline-flex items-center rounded-full bg-palm-950 px-7 py-3 text-sm font-semibold text-sand-50 transition hover:bg-black">Pesan</a>
    </div>
</div>

<script>
    (function () {
        const pricePerNight = {{ (float) $villa->price_per_night }};
        const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        const checkIn = document.getElementById('check_in_date');
        const checkOut = document.getElementById('check_out_date');
        const nightsEl = document.getElementById('nights');
        const subtotalEl = document.getElementById('subtotal');
        const totalEl = document.getElementById('totalPrice');

        const iso = (d) => d.toISOString().slice(0, 10);

        // Total berdenyut sekali setiap nilainya berubah (window.bvAnimate di layouts/_motion)
        function setTotal(value) {
            if (totalEl.textContent === value) return;
            totalEl.textContent = value;
            if (window.bvAnimate) window.bvAnimate(totalEl, 'bump');
        }

        function calculatePrice() {
            if (checkIn.value) {
                const next = new Date(checkIn.value);
                next.setDate(next.getDate() + 1);
                checkOut.min = iso(next);
                if (checkOut.value && checkOut.value < checkOut.min) checkOut.value = '';
            }

            let nights = 0;
            if (checkIn.value && checkOut.value) {
                nights = Math.ceil((new Date(checkOut.value) - new Date(checkIn.value)) / 86400000);
            }
            nights = Math.max(nights, 0);

            nightsEl.textContent = nights;
            subtotalEl.textContent = rupiah(nights * pricePerNight);
            setTotal(rupiah(nights * pricePerNight));
        }

        document.addEventListener('DOMContentLoaded', calculatePrice);
        checkIn.addEventListener('change', calculatePrice);
        checkOut.addEventListener('change', calculatePrice);
    })();

    // Tab bagian: tandai bagian yang sedang dibaca dan geser garis penandanya ke sana
    (function () {
        const bar = document.querySelector('[data-tabs]');
        const indicator = bar.querySelector('[data-tab-indicator]');
        const content = document.querySelector('[data-tab-content]');
        const tabs = Array.from(bar.querySelectorAll('[data-tab]'));
        const sections = tabs.map((tab) => document.getElementById(tab.dataset.tab));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let current = null;
        let queued = false;

        // Bagian aktif: yang terakhir melewati garis tepat di bawah tab (scroll-mt-40 pada tiap bagian
        // membuat tab yang diklik berhenti di atas garis ini). "Tentang" letaknya tepat di bawah tab,
        // jadi sudah aktif sejak halaman dibuka. Tidak ada yang aktif di luar kolom konten.
        function activeIndex() {
            const line = bar.getBoundingClientRect().bottom + 48;
            if (content.getBoundingClientRect().bottom < line) return -1;
            let index = -1;
            sections.forEach((section, i) => {
                if (section.getBoundingClientRect().top <= line) index = i;
            });
            return index;
        }

        function update() {
            queued = false;
            const index = activeIndex();
            if (index === current) return;
            current = index;

            // Semua ukuran dibaca dulu, baru kemudian ditulis, agar layout tidak dihitung ulang di tengah jalan
            const tab = tabs[index];
            const left = tab ? tab.offsetLeft : 0;
            const width = tab ? tab.offsetWidth : 0;
            const scrollLeft = bar.scrollLeft;
            const visibleWidth = bar.clientWidth;

            tabs.forEach((t, i) => {
                if (i === index) t.setAttribute('aria-current', 'true');
                else t.removeAttribute('aria-current');
            });

            if (!tab) {
                indicator.style.opacity = '0';
                return;
            }
            indicator.style.opacity = '1';
            indicator.style.width = width + 'px';
            indicator.style.transform = 'translateX(' + left + 'px)';

            // Di HP deretan tab bisa digeser: pastikan tab aktif terlihat
            if (left < scrollLeft || left + width > scrollLeft + visibleWidth) {
                bar.scrollTo({ left: Math.max(left - 16, 0), behavior: reduceMotion ? 'auto' : 'smooth' });
            }
        }

        function queue() {
            if (queued) return;
            queued = true;
            requestAnimationFrame(update);
        }

        // Lebar tab berubah saat ukuran layar atau font berubah: hitung ulang posisi garis
        function remeasure() {
            current = null;
            queue();
        }

        window.addEventListener('scroll', queue, { passive: true });
        window.addEventListener('resize', remeasure);
        if (document.fonts) document.fonts.ready.then(remeasure);
        update();
    })();

    // Bar pesan di HP turun selama form pesan terlihat
    (function () {
        const bookingBar = document.querySelector('[data-booking-bar]');
        const form = document.getElementById('booking');
        if (!('IntersectionObserver' in window)) return;

        new IntersectionObserver((entries) => {
            const formVisible = entries[0].isIntersecting;
            bookingBar.toggleAttribute('data-hidden', formVisible);
            bookingBar.toggleAttribute('inert', formVisible);
        }, { threshold: 0.15 }).observe(form);
    })();
</script>

@endsection
