<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo -->
            <div class="flex items-center">
                <h1 class="text-2xl font-bold text-amber-500"> Bali Villa</h1>
            </div>

            <!-- Navigation Menu (Desktop) -->
            <div class="hidden md:flex space-x-8">
                <a href="/" class="text-gray-700 hover:text-amber-500 transition">Home</a>
                <a href="/villas" class="text-gray-700 hover:text-amber-500 transition">Villas</a>
                <a href="/about" class="text-gray-700 hover:text-amber-500 transition">Tentang</a>
                <a href="/contact" class="text-gray-700 hover:text-amber-500 transition">Kontak</a>
            </div>

            <!-- CTA Button -->
            <div class="hidden md:flex">
                <a href="/villas" class="btn-primary">Pesan Sekarang</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button @click="open = !open" class="text-gray-700 hover:text-amber-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-data="{ open: false }" x-show="open" class="md:hidden pb-4 space-y-2">
            <a href="/" class="block text-gray-700 hover:text-amber-500 py-2">Home</a>
            <a href="/villas" class="block text-gray-700 hover:text-amber-500 py-2">Villas</a>
            <a href="/about" class="block text-gray-700 hover:text-amber-500 py-2">Tentang</a>
            <a href="/contact" class="block text-gray-700 hover:text-amber-500 py-2">Kontak</a>
            <a href="/villas" class="block btn-primary">Pesan Sekarang</a>
        </div>
    </div>
</nav>