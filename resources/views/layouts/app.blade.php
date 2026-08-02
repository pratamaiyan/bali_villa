<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bali Villa - Pesan Villa Impian Anda')</title>
    
    <!-- Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine JS -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        @layer components {
            .btn-primary {
                @apply px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition;
            }
            
            .btn-secondary {
                @apply px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition;
            }
        }
    </style>
</head>
<body class="bg-white text-gray-900">
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')
</body>
</html>