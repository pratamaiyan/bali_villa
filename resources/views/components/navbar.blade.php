@php
    $links = [
        ['Beranda', url('/'), request()->is('/')],
        ['Villa', url('/villas'), request()->is('villas*', 'villa/*')],
        ['Tentang', url('/about'), request()->is('about')],
        ['Kontak', url('/contact'), request()->is('contact')],
    ];
@endphp
<nav x-data="{ mobile: false }" data-site-header class="sticky top-0 z-50 border-b border-sand-200/70 bg-sand-50/90 backdrop-blur-lg" style="view-transition-name: site-header">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[72px] items-center justify-between">

            <!-- Logo: nama situs sebagai wordmark -->
            <a href="{{ url('/') }}" class="font-display text-2xl font-semibold uppercase tracking-[0.22em] text-palm-950">Bali Villa</a>

            <!-- Navigation Menu (Desktop) -->
            <div class="hidden items-center gap-9 md:flex">
                @foreach($links as [$label, $href, $active])
                    <a href="{{ $href }}" @if($active) aria-current="page" @endif
                       class="relative py-2 text-sm font-medium transition {{ $active ? 'text-palm-950' : 'text-palm-900/65 hover:text-palm-950' }}">
                        {{ $label }}
                        @if($active)
                            <span class="absolute inset-x-0 bottom-0.5 h-px bg-clay-600" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </div>

            <!-- Aksi (Desktop) -->
            <div class="hidden items-center gap-3 md:flex">
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-card bg-clay-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-clay-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16"/></svg>
                        Admin Panel
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-card px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">Keluar</button>
                    </form>
                @endif
                <a href="{{ route('booking.lookup') }}" class="inline-flex items-center rounded-card bg-palm-900 px-5 py-2.5 text-sm font-semibold text-sand-50 transition hover:bg-palm-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2">Cek Pesanan</a>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="mobile = !mobile" class="-mr-2 flex h-10 w-10 items-center justify-center text-palm-950 md:hidden" aria-label="Menu" :aria-expanded="mobile">
                <svg x-show="!mobile" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="mobile" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobile" x-cloak x-transition data-menu class="border-t border-sand-200 pb-5 pt-2 md:hidden">
            @foreach($links as [$label, $href, $active])
                <a href="{{ $href }}" style="--i: {{ $loop->index }}" @if($active) aria-current="page" @endif
                   class="flex items-center justify-between border-b border-sand-200/70 py-3.5 font-display text-xl {{ $active ? 'text-palm-950' : 'text-palm-900/75' }}">
                    {{ $label }}
                    @if($active)
                        <span class="h-1.5 w-1.5 rounded-full bg-clay-600" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach

            <div style="--i: {{ count($links) }}" class="mt-5 space-y-2">
                <a href="{{ route('booking.lookup') }}" class="flex w-full items-center justify-center rounded-card bg-palm-900 px-5 py-3 text-sm font-semibold text-sand-50">Cek Pesanan</a>
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-card bg-clay-50 px-4 py-3 text-sm font-semibold text-clay-700">Admin Panel</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-card px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</nav>
