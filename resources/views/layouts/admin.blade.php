<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Bali Villa')</title>

    @include('layouts._head')
</head>
@php
    $nav = [
        ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard'), 'computer'],
        ['Booking', route('admin.bookings'), request()->routeIs('admin.bookings', 'admin.booking.*'), 'calendar-outline'],
        ['Villa', route('admin.villas'), request()->routeIs('admin.villas', 'admin.villa.*'), 'bedroom'],
        ['Pengguna', route('admin.users'), request()->routeIs('admin.users', 'admin.user.*'), 'group'],
        ['Pesan', route('admin.messages'), request()->routeIs('admin.messages', 'admin.message.*'), 'email'],
        ['Laporan', route('admin.reports'), request()->routeIs('admin.reports'), 'pie-chart'],
    ];
    $adminUser = auth()->user();
    $unreadMessageCount = \App\Models\ContactMessage::where('is_read', false)->count();
@endphp
<body class="bg-sand-50 font-sans text-palm-950 antialiased" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">

    <!-- Mobile top bar -->
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-sand-200 bg-sand-50/90 px-4 backdrop-blur lg:hidden">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-palm-800 text-sand-100">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-5h4v5"/></svg>
            </span>
            <span class="font-display text-lg font-semibold text-palm-900">Admin</span>
        </a>
        <button @click="sidebar = true" class="flex h-10 w-10 items-center justify-center rounded-full border border-sand-200 bg-white text-palm-900" aria-label="Buka menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </header>

    <!-- Mobile overlay -->
    <div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false" class="fixed inset-0 z-40 bg-palm-950/50 backdrop-blur-sm lg:hidden"></div>

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-palm-950 text-sand-100 transition-transform duration-200 lg:translate-x-0"
           :class="sidebar ? '!translate-x-0' : ''">
        <div class="flex h-16 items-center justify-between px-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sand-100 text-palm-900">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-5h4v5"/></svg>
                </span>
                <span>
                    <span class="block font-display text-lg font-semibold leading-none">Bali Villa</span>
                    <span class="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-clay-300">Admin</span>
                </span>
            </a>
            <button @click="sidebar = false" class="-m-2 p-2 text-sand-200/60 hover:text-white lg:hidden" aria-label="Tutup menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <nav class="mt-6 flex-1 space-y-1 overflow-y-auto px-3">
            @foreach($nav as [$label, $href, $active, $icon])
                <a href="{{ $href }}"
                   @if($active) aria-current="page" @endif
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-white/10 text-white' : 'text-sand-200/70 hover:bg-white/5 hover:text-white' }}">
                    <x-icon :name="$icon" light class="h-5 w-5 {{ $active ? '!opacity-100' : '!opacity-60' }}" />
                    {{ $label }}
                    @if($label === 'Pesan' && $unreadMessageCount > 0)
                        <span class="ml-auto rounded-full bg-clay-500 px-2 py-0.5 text-[11px] font-bold text-white">{{ $unreadMessageCount > 99 ? '99+' : $unreadMessageCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-3">
            <a href="{{ url('/') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-sand-200/70 transition hover:bg-white/5 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat situs
            </a>

            <div class="mt-2 flex items-center gap-3 rounded-xl bg-white/5 p-3">
                <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-clay-500 text-sm font-bold text-white">{{ strtoupper(substr($adminUser->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ $adminUser->name }}</p>
                    <p class="truncate text-xs text-sand-200/50">{{ $adminUser->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="-m-2.5 p-2.5 text-sand-200/60 transition hover:text-white" title="Keluar" aria-label="Keluar">
                        <x-icon name="logout" light class="h-5 w-5" />
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Content -->
    <div class="lg:pl-64">
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:py-10">
            @yield('content')
        </main>
    </div>

    @include('layouts._flash')
</body>
</html>
