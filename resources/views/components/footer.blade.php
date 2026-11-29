<footer class="mt-24 bg-palm-950 text-sand-100">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-12 md:grid-cols-12">

            <!-- About -->
            <div class="md:col-span-5" data-reveal>
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sand-100 text-palm-900">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-5h4v5"/></svg>
                    </span>
                    <span class="font-display text-2xl font-semibold">Bali Villa</span>
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-sand-200/70">
                    Platform terpercaya untuk menemukan dan memesan villa terbaik di Bali, dengan harga yang jujur dan pelayanan yang hangat.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="md:col-span-2" data-reveal>
                <h4 class="mb-4 text-xs font-bold uppercase tracking-[0.18em] text-clay-300">Menu</h4>
                <ul class="space-y-0.5 text-sm text-sand-200/70">
                    <li><a href="{{ url('/') }}" class="inline-block py-1.5 transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ url('/villas') }}" class="inline-block py-1.5 transition hover:text-white">Villa</a></li>
                    <li><a href="{{ route('booking.lookup') }}" class="inline-block py-1.5 transition hover:text-white">Cek Pesanan</a></li>
                    <li><a href="{{ url('/about') }}" class="inline-block py-1.5 transition hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ url('/contact') }}" class="inline-block py-1.5 transition hover:text-white">Kontak</a></li>
                </ul>
            </div>

            <!-- Information -->
            <div class="md:col-span-2" data-reveal>
                <h4 class="mb-4 text-xs font-bold uppercase tracking-[0.18em] text-clay-300">Informasi</h4>
                <ul class="space-y-0.5 text-sm text-sand-200/70">
                    <li><a href="#" class="inline-block py-1.5 transition hover:text-white">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="inline-block py-1.5 transition hover:text-white">Kebijakan Privasi</a></li>
                    <li><a href="#" class="inline-block py-1.5 transition hover:text-white">FAQ</a></li>
                    <li><a href="#" class="inline-block py-1.5 transition hover:text-white">Blog</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="md:col-span-3" data-reveal>
                <h4 class="mb-4 text-xs font-bold uppercase tracking-[0.18em] text-clay-300">Hubungi Kami</h4>
                <ul class="space-y-3.5 text-sm text-sand-200/70">
                    <li class="flex items-center gap-3">
                        <x-icon name="email" light class="h-5 w-5" />
                        info@balivilla.com
                    </li>
                    <li class="flex items-center gap-3">
                        <x-icon name="telephone" light class="h-5 w-5" />
                        +62 812-3456-7890
                    </li>
                    <li class="flex items-center gap-3">
                        <x-icon name="location" light class="h-5 w-5" />
                        Ubud, Bali, Indonesia
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-xs text-sand-200/50 sm:flex-row">
            <p>&copy; {{ date('Y') }} Bali Villa. Semua hak dilindungi.</p>
            <div class="flex gap-6">
                <a href="#" class="inline-block py-2 transition hover:text-white">Facebook</a>
                <a href="#" class="inline-block py-2 transition hover:text-white">Instagram</a>
                <a href="#" class="inline-block py-2 transition hover:text-white">Twitter</a>
            </div>
        </div>
    </div>
</footer>
