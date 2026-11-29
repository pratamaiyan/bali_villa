@php
    $links = [
        ['Beranda', url('/'), request()->is('/')],
        ['Villa', url('/villas'), request()->is('villas*', 'villa/*')],
        ['Tentang', url('/about'), request()->is('about')],
        ['Kontak', url('/contact'), request()->is('contact')],
    ];
@endphp
<nav x-data="{ mobile: false }" data-site-header class="sticky top-0 z-50 border-b border-sand-200/70 bg-sand-50/85 backdrop-blur-lg" style="view-transition-name: site-header">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[72px] items-center justify-between">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="group flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-palm-800 text-sand-100 transition duration-500 ease-out motion-safe:group-hover:-rotate-6 motion-safe:group-hover:scale-105">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-5h4v5"/></svg>
                </span>
                <span class="font-display text-xl font-semibold tracking-tight text-palm-900">Bali Villa</span>
            </a>

            <!-- Navigation Menu (Desktop) -->
            <div class="hidden items-center gap-1 md:flex">
                @foreach($links as [$label, $href, $active])
                    <a href="{{ $href }}"
                       class="rounded-full px-4 py-2 text-sm font-medium transition {{ $active ? 'bg-palm-100 text-palm-900' : 'text-palm-900/70 hover:bg-palm-50 hover:text-palm-900' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Aksi (Desktop) -->
            <div class="hidden items-center gap-3 md:flex">
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full bg-clay-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-clay-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16"/></svg>
                        Admin Panel
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">Keluar</button>
                    </form>
                @endif
                <a href="{{ route('booking.lookup') }}" class="btn-solid !py-2.5">Cek Pesanan</a>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="mobile = !mobile" class="flex h-10 w-10 items-center justify-center rounded-full border border-sand-200 bg-white text-palm-900 md:hidden" aria-label="Menu">
                <svg x-show="!mobile" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="mobile" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobile" x-cloak x-transition data-menu class="space-y-1 border-t border-sand-200 pb-5 pt-3 md:hidden">
            @foreach($links as [$label, $href, $active])
                <a href="{{ $href }}" style="--i: {{ $loop->index }}" class="block rounded-xl px-4 py-3 text-sm font-medium {{ $active ? 'bg-palm-100 text-palm-900' : 'text-palm-900/80 hover:bg-palm-50' }}">{{ $label }}</a>
            @endforeach

            <div style="--i: {{ count($links) }}" class="mt-3 space-y-1 border-t border-sand-200 pt-3">
                <a href="{{ route('booking.lookup') }}" class="btn-solid w-full">Cek Pesanan</a>
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-xl bg-clay-50 px-4 py-3 text-sm font-semibold text-clay-700">Admin Panel</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-xl px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</nav>
