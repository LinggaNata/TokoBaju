{{-- resources/views/admin/products/index.blade.php --}}
@extends('layouts.app')

@section('styles')
<style>
    .container-centered {
        max-width: 1200px;
        margin: 3rem auto;
        padding: 0 1rem;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .admin-header h2 {
        color: #333;
        font-size: 1.8rem;
        font-weight: 700;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        text-align: center;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .btn-warning {
        background: #f59e0b;
        color: white;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.15);
    }

    .product-image {
        width: 100%;
        height: 230px;
        object-fit: cover;
        background: #f0f0f0;
    }

    .product-info {
        padding: 1.5rem;
    }

    .product-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .product-category {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        background: #e0e7ff;
        color: #4338ca;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .product-description {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.5;
    }

    .product-price {
        font-size: 1.4rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 0.5rem;
    }

    .product-stock {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .stock-available {
        background: #d1fae5;
        color: #065f46;
    }

    .stock-low {
        background: #fed7aa;
        color: #92400e;
    }

    .stock-out {
        background: #fee2e2;
        color: #991b1b;
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .alert {
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }
</style>
@endsection

@section('content')
<div class="container-centered">
    @if(session('success'))
        <div class="alert">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="admin-header">
        <h2>📦 Kelola Produk</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            ➕ Tambah Produk Baru
        </a>
    </div>

    @if($products->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <h3 class="text-lg font-semibold">Belum Ada Produk</h3>
            <p class="text-gray-600 mb-4">Mulai tambahkan produk pertama Anda untuk ditampilkan di katalog.</p>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                ➕ Tambah Produk Pertama
            </a>
        </div>
    @else
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-card">

                    {{-- ✅ FIXED BAGIAN GAMBAR PRODUK --}}
                    @if($product->image && file_exists(public_path('images/products/' . $product->image)))
                        <img 
                            src="{{ asset('images/products/' . $product->image) }}" 
                            alt="{{ $product->name }}" 
                            class="product-image">
                    @else
                        <div class="product-image flex items-center justify-center text-5xl bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
                            👕
                        </div>
                    @endif

                    <div class="product-info">
                        <h3 class="product-name">{{ $product->name }}</h3>

                        @if($product->category)
                            <span class="product-category">{{ $product->category }}</span>
                        @endif

                        @if($product->description)
                            <p class="product-description">{{ Str::limit($product->description, 100) }}</p>
                        @endif

                        <div class="product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        @if(isset($product->stock))
                            <span class="product-stock {{ $product->stock > 10 ? 'stock-available' : ($product->stock > 0 ? 'stock-low' : 'stock-out') }}">
                                📦 Stok: {{ $product->stock }}
                            </span>
                        @endif

                        <div class="product-actions">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" 
                                  method="POST" 
                                  style="flex: 1;"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="width: 100%;">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
