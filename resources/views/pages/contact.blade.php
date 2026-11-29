@extends('layouts.app')

@section('title', 'Hubungi Kami - Bali Villa')

@section('content')

<!-- Header -->
<section class="mx-auto max-w-7xl px-4 pb-8 pt-16 sm:px-6 lg:px-8 lg:pt-24">
    <p class="eyebrow" data-reveal>Kontak</p>
    <h1 class="mt-4 max-w-3xl font-display text-5xl font-semibold leading-[1.05] tracking-tight text-palm-900 sm:text-6xl" data-reveal="mist">
        Ada yang bisa kami bantu?
    </h1>
    <p class="mt-5 max-w-xl text-palm-900/70" data-reveal>Tim kami siap membantu Anda 24/7. Kirim pesan atau hubungi kami langsung.</p>
</section>

<!-- Main -->
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-5">

        <!-- Info -->
        <div class="space-y-5 lg:col-span-2">
            <div class="card rounded-card flex gap-4 p-6" data-reveal="left">
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-palm-100">
                    <x-icon name="email" class="h-6 w-6" />
                </span>
                <div class="text-sm">
                    <h3 class="font-display text-lg font-semibold text-palm-900">Email</h3>
                    <p class="mt-0.5"><a href="mailto:info@balivilla.com" class="inline-block py-1 font-semibold text-palm-800 hover:underline">info@balivilla.com</a> <span class="text-palm-900/50">&middot; pertanyaan umum</span></p>
                    <p class="mt-0.5"><a href="mailto:support@balivilla.com" class="inline-block py-1 font-semibold text-palm-800 hover:underline">support@balivilla.com</a> <span class="text-palm-900/50">&middot; bantuan teknis</span></p>
                </div>
            </div>

            <div class="card rounded-card flex gap-4 p-6" data-reveal="left">
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-clay-100">
                    <x-icon name="telephone" class="h-6 w-6" />
                </span>
                <div class="text-sm">
                    <h3 class="font-display text-lg font-semibold text-palm-900">Telepon</h3>
                    <p class="mt-0.5"><a href="tel:+6281234567890" class="inline-block py-1 font-semibold text-palm-800 hover:underline">+62 812-3456-7890</a> <span class="text-palm-900/50">&middot; WhatsApp 08:00-22:00 WIB</span></p>
                    <p class="mt-0.5"><a href="tel:+62361999888" class="inline-block py-1 font-semibold text-palm-800 hover:underline">+62 361-999-888</a> <span class="text-palm-900/50">&middot; kantor 09:00-17:00 WIB</span></p>
                </div>
            </div>

            <div class="card rounded-card flex gap-4 p-6" data-reveal="left">
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-sand-200">
                    <x-icon name="location" class="h-6 w-6" />
                </span>
                <div class="text-sm">
                    <h3 class="font-display text-lg font-semibold text-palm-900">Alamat</h3>
                    <p class="mt-1 leading-relaxed text-palm-900/75">Jalan Raya Ubud No. 123<br>Ubud, Gianyar<br>Bali 80571, Indonesia</p>
                </div>
            </div>

            <div class="rounded-card bg-palm-900 p-6 text-sand-100" data-reveal="left">
                <h3 class="font-display text-lg font-semibold">Jam operasional</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li class="flex justify-between"><span class="text-sand-200/70">Senin - Jumat</span><span class="font-semibold">09:00 - 18:00</span></li>
                    <li class="flex justify-between"><span class="text-sand-200/70">Sabtu</span><span class="font-semibold">10:00 - 16:00</span></li>
                    <li class="flex justify-between"><span class="text-sand-200/70">Minggu</span><span class="font-semibold">Dengan janji</span></li>
                    <li class="border-t border-white/10 pt-2.5 font-semibold text-clay-300">Darurat: tersedia 24/7</li>
                </ul>
            </div>
        </div>

        <!-- Form -->
        <div class="lg:col-span-3">
            <div id="kirim-pesan" class="card rounded-card scroll-mt-28 p-6 sm:p-10" data-reveal>
                <h2 class="font-display text-3xl font-semibold text-palm-900">Kirim pesan</h2>
                <p class="mt-3 text-sm text-palm-900/65">Isi form di bawah ini dan kami akan menghubungi Anda sesegera mungkin.</p>

                <form method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-5"
                      x-data="{ busy: false }" @submit="busy = true" @pageshow.window="busy = false">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="label" for="c-name">Nama lengkap *</label>
                            <input id="c-name" name="name" type="text" maxlength="100" value="{{ old('name', auth()->user()?->name) }}" class="field @error('name') !border-red-400 @enderror" placeholder="Nama Anda" required>
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label" for="c-email">Email *</label>
                            <input id="c-email" name="email" type="email" maxlength="150" value="{{ old('email', auth()->user()?->email) }}" class="field @error('email') !border-red-400 @enderror" placeholder="nama@email.com" required>
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="label" for="c-phone">Nomor telepon</label>
                            <input id="c-phone" name="phone" type="tel" maxlength="30" value="{{ old('phone', auth()->user()?->phone) }}" class="field @error('phone') !border-red-400 @enderror" placeholder="+62 812-3456-7890">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label" for="c-subject">Subjek *</label>
                            <select id="c-subject" name="subject" class="field @error('subject') !border-red-400 @enderror" required>
                                <option value="">Pilih subjek</option>
                                @foreach(App\Models\ContactMessage::SUBJECTS as $key => $label)
                                    <option value="{{ $key }}" @selected(old('subject') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="label" for="c-message">Pesan *</label>
                        <textarea id="c-message" name="message" rows="6" maxlength="3000" class="field @error('message') !border-red-400 @enderror" placeholder="Tuliskan pesan Anda di sini..." required>{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="c-agree" class="flex items-start gap-3 text-sm text-palm-900/75">
                            <input type="checkbox" id="c-agree" name="agree" value="1" @checked(old('agree')) class="mt-0.5 h-4 w-4 rounded border-sand-300 text-palm-700 focus:ring-palm-500" required>
                            <span>Saya setuju dengan <a href="#" class="font-semibold text-palm-800 hover:underline">kebijakan privasi</a> Bali Villa</span>
                        </label>
                        @error('agree')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" :disabled="busy" class="btn-solid w-full !py-3.5">
                        <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                        <span x-text="busy ? 'Mengirim...' : 'Kirim pesan'">Kirim pesan</span>
                    </button>
                    <p class="text-center text-xs text-palm-900/50">Kami akan merespons pesan Anda dalam waktu 24 jam.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="mt-12 bg-sand-100 py-24">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <p class="eyebrow" data-reveal>FAQ</p>
            <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-palm-900" data-reveal="mist">Pertanyaan yang sering diajukan</h2>
        </div>

        <div class="mt-12 space-y-3">
            @foreach([
                ['Berapa lama proses booking?', 'Proses booking hanya membutuhkan sekitar 5-10 menit. Pilih villa, tentukan tanggal, dan pemesanan Anda langsung tercatat.'],
                ['Apakah ada biaya pembatalan?', 'Pembatalan gratis hingga 7 hari sebelum check-in. Pembatalan kurang dari 7 hari dikenakan biaya 50% dari total harga.'],
                ['Bagaimana cara pembayaran?', 'Kami menerima transfer bank, kartu kredit, dan e-wallet. Detail pembayaran dikonfirmasi oleh tim kami setelah pemesanan.'],
                ['Apakah villa termasuk cleaning service?', 'Ya, semua villa menyediakan daily cleaning service. Cleaning tambahan dapat diminta dengan biaya khusus.'],
                ['Jam berapa check-in dan check-out?', 'Check-in pukul 14:00 dan check-out pukul 11:00. Early check-in dan late check-out tersedia dengan biaya tambahan.'],
                ['Apakah villa menerima hewan peliharaan?', 'Kebijakannya berbeda di setiap villa. Hubungi kami atau cek peraturan di halaman detail villa.'],
            ] as [$q, $a])
                <details class="card rounded-card group p-6 open:shadow-lift" data-reveal>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-lg font-semibold text-palm-900">
                        {{ $q }}
                        <svg class="h-5 w-5 flex-shrink-0 text-palm-600 transition group-open:rotate-45" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-palm-900/70">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="px-4 py-24 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl rounded-card bg-palm-900 px-8 py-16 text-center sm:px-16" data-reveal="zoom">
        <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold leading-tight tracking-tight text-white">Masih ada pertanyaan?</h2>
        <p class="mx-auto mt-4 max-w-xl text-sand-100/75">Tim customer support kami siap membantu kapan saja.</p>
        <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="tel:+6281234567890" class="btn-clay">Hubungi via telepon</a>
            <a href="mailto:info@balivilla.com" class="inline-flex items-center justify-center rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Kirim email</a>
        </div>
    </div>
</section>

@endsection
