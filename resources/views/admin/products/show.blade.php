{{-- resources/views/admin/products/show.blade.php --}}
@extends('layouts.app')

@section('styles')
<style>
    .container-centered {
        max-width: 900px;
        margin: 3rem auto;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .product-header {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    @media (min-width: 768px) {
        .product-header {
            flex-direction: row;
            align-items: flex-start;
        }
    }

    .product-image {
        flex: 1;
        border-radius: 12px;
        overflow: hidden;
        background: #f9f9f9;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-info {
        flex: 1;
    }

    .product-info h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .product-category {
        display: inline-block;
        padding: 0.4rem 1rem;
        background: #e0e7ff;
        color: #4338ca;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .product-description {
        color: #555;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }

    .product-price {
        font-size: 1.8rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .product-stock {
        display: inline-block;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }

    .stock-available { background: #d1fae5; color: #065f46; }
    .stock-low { background: #fed7aa; color: #92400e; }
    .stock-out { background: #fee2e2; color: #991b1b; }

    .btn-back {
        display: inline-block;
        margin-top: 2rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
    }
</style>
@endsection

@section('content')
<div class="container-centered">
    <div class="product-header">

        {{-- ✅ Gambar produk --}}
        <div class="product-image">
            @if($product->image && file_exists(public_path('images/products/' . $product->image)))
                <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="w-full h-full flex items-center justify-center text-6xl bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
                    👕
                </div>
            @endif
        </div>

        <div class="product-info">
            <h1>{{ $product->name }}</h1>

            @if($product->category)
                <span class="product-category">{{ $product->category }}</span>
            @endif

            <p class="product-description">{{ $product->description ?? 'Tidak ada deskripsi produk.' }}</p>

            <div class="product-price">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            @if(isset($product->stock))
                <span class="product-stock 
                    {{ $product->stock > 10 ? 'stock-available' : ($product->stock > 0 ? 'stock-low' : 'stock-out') }}">
                    📦 Stok: {{ $product->stock }}
                </span>
            @endif
        </div>
    </div>

<a href="{{ route('produk') }}" class="btn-back">⬅️ Kembali ke Daftar Produk</a>
</div>
@endsection
