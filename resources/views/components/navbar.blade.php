<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/" class="text-2xl font-bold text-amber-500"> Bali Villa</a>
            </div>

            <!-- Navigation Menu (Desktop) -->
            <div class="hidden md:flex space-x-8">
                <a href="/" class="text-gray-700 hover:text-amber-500 transition">Home</a>
                <a href="/villas" class="text-gray-700 hover:text-amber-500 transition">Villas</a>
                <a href="/about" class="text-gray-700 hover:text-amber-500 transition">Tentang</a>
                <a href="/contact" class="text-gray-700 hover:text-amber-500 transition">Kontak</a>
            </div>

            <!-- Auth Section (Desktop) -->
            <div class="hidden md:flex space-x-3">
                @auth
                    <!-- Admin Button (Hanya untuk Admin) -->
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition font-semibold text-sm">
                            <img src="{{ asset('image/pie-chart.png') }}" alt="Admin" class="w-5 h-5">
                            <span>Admin Panel</span>
                        </a>
                    @endif
                    
                    <!-- User Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                            <img src="{{ asset('image/user.png') }}" alt="User" class="w-6 h-6">
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                            <a href="{{ route('profile') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-amber-50 transition">
                                <img src="{{ asset('image/user.png') }}" alt="Profile" class="w-5 h-5">
                                <span>Profile</span>
                            </a>
                            <a href="{{ route('bookings') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-amber-50 transition">
                                <img src="{{ asset('image/calendar-outline.png') }}" alt="Bookings" class="w-5 h-5">
                                <span>Booking Saya</span>
                            </a>
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-amber-50 transition">
                                <img src="{{ asset('image/pie-chart.png') }}" alt="Dashboard" class="w-5 h-5">
                                <span>Dashboard</span>
                            </a>
                            <hr class="my-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                    <img src="{{ asset('image/logout.png') }}" alt="Logout" class="w-5 h-5">
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- User Not Logged In -->
                    <a href="{{ route('login') }}" class="px-4 py-2 border-2 border-amber-500 text-amber-500 rounded-lg hover:bg-amber-50 transition font-semibold">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition font-semibold">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button x-data="{ open: false }" @click="open = !open" class="text-gray-700 hover:text-amber-500">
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
            
            <!-- Mobile Auth Section -->
            <div class="pt-4 space-y-2 border-t">
                @auth
                    <p class="text-gray-700 font-semibold px-4">Halo, {{ Auth::user()->name }}</p>
                    
                    <!-- Admin Link (Hanya untuk Admin) -->
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-2 text-blue-600 hover:bg-blue-50 rounded-lg transition font-semibold">
                            <img src="{{ asset('image/pie-chart.png') }}" alt="Admin" class="w-5 h-5">
                            <span>Admin Panel</span>
                        </a>
                    @endif
                    
                    <a href="{{ route('profile') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg transition">
                        <img src="{{ asset('image/user.png') }}" alt="Profile" class="w-5 h-5">
                        <span>Profile</span>
                    </a>
                    <a href="{{ route('bookings') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg transition">
                        <img src="{{ asset('image/calendar-outline.png') }}" alt="Bookings" class="w-5 h-5">
                        <span>Booking Saya</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg transition">
                        <img src="{{ asset('image/pie-chart.png') }}" alt="Dashboard" class="w-5 h-5">
                        <span>Dashboard</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                            <img src="{{ asset('image/logout.png') }}" alt="Logout" class="w-5 h-5">
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-center px-4 py-2 border-2 border-amber-500 text-amber-500 rounded-lg hover:bg-amber-50 transition font-semibold">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="block text-center px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition font-semibold">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>