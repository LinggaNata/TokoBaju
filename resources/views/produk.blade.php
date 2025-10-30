@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">🛍️ Katalog Produk</h1>
        <p class="text-xl text-gray-100">Jelajahi koleksi lengkap fashion berkualitas</p>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <!-- Search & Filter Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <form action="{{ route('produk') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-1">
                    <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
                        🔍 Cari Produk
                    </label>
                    <input 
                        type="text" 
                        name="search" 
                        id="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari nama produk..."
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                    >
                </div>

                <!-- Category Filter -->
                <div>
                    <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">
                        📁 Kategori
                    </label>
                    <select 
                        name="category" 
                        id="category"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition bg-white"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ ($category ?? '') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex gap-2 items-end">
                    <button 
                        type="submit" 
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-full font-semibold hover:shadow-lg transform hover:-translate-y-1 transition"
                    >
                        Cari
                    </button>
                    <a 
                        href="{{ route('produk') }}" 
                        class="px-6 py-3 bg-gray-200 text-gray-700 rounded-full font-semibold hover:bg-gray-300 transition"
                    >
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- ✅ Tambah Produk Button -->
    
    <div class="flex justify-end mb-6">
        <a href="{{ route('produk.create') }}" 
           class="inline-flex items-center bg-gradient-to-r from-green-500 to-emerald-600 text-white px-5 py-3 rounded-full font-semibold shadow-md hover:shadow-lg hover:-translate-y-1 transition">
            ➕ Tambah Produk
        </a>
    </div>
    

    <!-- Results Info -->
    @if($search || $category)
    <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 mb-6 rounded">
        <p class="text-indigo-700 font-medium">
            Menampilkan {{ $products->total() }} produk
            @if($search)
                untuk pencarian "<strong>{{ $search }}</strong>"
            @endif
            @if($category)
                dalam kategori "<strong>{{ $category }}</strong>"
            @endif
        </p>
    </div>
    @endif

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
        @forelse($products as $index => $product)
        <a href="{{ route('produk.show', $product->id) }}" class="group">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
                <!-- Product Image -->
                <div class="relative overflow-hidden">
                    @if($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img 
                            src="{{ asset('storage/' . $product->image) }}" 
                            alt="{{ $product->name }}"
                            class="w-full h-64 object-cover group-hover:scale-110 transition duration-500"
                        >
                    @elseif($product->image && file_exists(public_path('images/products/' . $product->image)))
                        <img 
                            src="{{ asset('images/products/' . $product->image) }}" 
                            alt="{{ $product->name }}"
                            class="w-full h-64 object-cover group-hover:scale-110 transition duration-500"
                        >
                    @else
                        <div class="w-full h-64 bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-6xl text-white">
                            👕
                        </div>
                    @endif
                    
                    @if($product->category)
                        <span class="absolute top-3 right-3 bg-white px-3 py-1 rounded-full text-xs font-bold text-indigo-600 shadow-md">
                            {{ $product->category }}
                        </span>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-1">
                        {{ $product->name }}
                    </h3>
                    
                    @if($product->description)
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                            {{ $product->description }}
                        </p>
                    @endif
                    
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-indigo-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        
                        @if(isset($product->stock))
                            <span class="text-xs {{ $product->stock > 0 ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }} px-3 py-1 rounded-full font-semibold">
                                {{ $product->stock > 0 ? '✓ Stok: ' . $product->stock : 'Habis' }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-2xl shadow-lg p-16 text-center">
                <div class="text-8xl mb-4">😔</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-gray-600 mb-6">Coba ubah kata kunci pencarian atau kategori</p>
                <a href="{{ route('produk') }}" class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-indigo-700 transition">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="flex justify-center">
        <nav class="flex gap-2">
            {{-- Previous Button --}}
            @if ($products->onFirstPage())
                <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                    « Prev
                </span>
            @else
                <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 bg-white border-2 border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition font-semibold">
                    « Prev
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                @if ($page == $products->currentPage())
                    <span class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-4 py-2 bg-white border-2 border-gray-300 text-gray-700 rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition font-semibold">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Button --}}
            @if ($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 bg-white border-2 border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition font-semibold">
                    Next »
                </a>
            @else
                <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                    Next »
                </span>
            @endif
        </nav>
    </div>
    @endif
</div>
@endsection
