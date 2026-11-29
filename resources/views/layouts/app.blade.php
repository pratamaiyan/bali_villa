<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bali Villa - Pesan Villa Impian Anda')</title>

    @include('layouts._head')
    @include('layouts._page-transition')
    @include('layouts._motion')
</head>
<body class="bg-sand-50 font-sans text-palm-950 antialiased">
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
        {{-- Penanda akhir konten untuk transisi halaman (lihat layouts/_page-transition) --}}
        <div id="akhir-konten"></div>
    </main>

    <!-- Footer -->
    @include('components.footer')

    @include('layouts._flash')

    {{-- Mulai animasi (layouts/_motion) begitu seluruh konten terbaca, tanpa menunggu Alpine dari CDN --}}
    <script>window.bvMotionStart && window.bvMotionStart();</script>
</body>
</html>
