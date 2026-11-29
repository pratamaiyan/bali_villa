<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bali Villa')</title>

    @include('layouts._head')
</head>
<body class="min-h-screen bg-sand-50 font-sans text-palm-950 antialiased">

    <!-- Lanskap di bagian bawah, memudar ke warna latar di atasnya -->
    <div class="pointer-events-none fixed inset-0 z-0" aria-hidden="true">
        <img src="@yield('photo', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=2400&q=80')"
             alt="" class="h-full w-full object-cover object-center">
        <div class="absolute inset-x-0 top-0 h-2/5 bg-gradient-to-b from-sand-50 via-sand-50/60 to-transparent"></div>
        <div class="absolute inset-0 bg-palm-950/10"></div>
    </div>

    <div class="relative z-10 flex min-h-screen flex-col">

        <!-- Top bar -->
        <header class="flex items-center justify-center px-5 py-5 sm:px-10 sm:py-7">
            {{-- Sengaja tanpa tautan ke situs tamu: halaman ini hanya pintu masuk admin --}}
            <span class="inline-flex items-center gap-2">
                <svg class="h-6 w-6 text-palm-900" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-5h4v5"/></svg>
                <span class="whitespace-nowrap font-display text-xl font-semibold tracking-tight text-palm-900">Bali Villa</span>
            </span>
        </header>

        <!-- Kartu form -->
        <main class="flex flex-1 items-start justify-center px-4 pb-16 pt-6 sm:items-center sm:pt-0">
            <div class="w-full @yield('card_width', 'max-w-4xl') rounded-3xl border border-white/60 bg-white/30 p-7 shadow-[0_12px_40px_-12px_rgba(13,32,26,0.35)] backdrop-blur-xl backdrop-saturate-150 sm:p-10">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
