<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Toko Baju KYSS' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg sticky top-0 z-50" x-data="{ openProduk: false }">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-white text-2xl font-bold flex items-center gap-2">
                    <span>👕</span>
                    <span>Toko Baju KYSS</span>
                </a>

                <!-- Navigation Menu -->
                <ul class="flex gap-8 items-center">
                    <li><a href="{{ route('home') }}" class="text-white hover:text-gray-200 transition font-medium">Home</a></li>

                    <!-- 🔽 Dropdown Produk -->
                    <li class="relative" @mouseenter="openProduk = true" @mouseleave="openProduk = false">
                        <button 
                            class="text-white hover:text-gray-200 transition font-medium flex items-center gap-1 focus:outline-none">
                            Produk
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mt-[2px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Content -->
                        <div 
                            x-cloak 
                            x-show="openProduk" 
                            x-transition
                            class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50"
                        >
                            <a href="{{ route('produk') }}" 
                               class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                                🛍️ Lihat Produk
                            </a>
                            <a href="{{ route('products.index') }}" 
                               class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                                ⚙️ Kelola Produk
                            </a>
                        </div>
                    </li>

                    <li><a href="{{ route('tentang') }}" class="text-white hover:text-gray-200 transition font-medium">Tentang</a></li>
                    <li><a href="{{ route('kontak') }}" class="text-white hover:text-gray-200 transition font-medium">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="container mx-auto px-4 py-8 text-center">
            <p class="mb-2">&copy; 2025 Toko Baju KYSS. All rights reserved.</p>
            <p class="text-gray-400">📍 Jl. keriyasa No. 4, Bali | 📞 081523568931</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
