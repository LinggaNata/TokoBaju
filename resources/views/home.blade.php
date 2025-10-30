{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('styles')
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
    .hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white; text-align: center;
        padding: 5rem 2rem; position: relative;
        overflow: hidden; width: 100%;
    }
    .hero::before {
        content: ''; position: absolute; top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 15s ease-in-out infinite;
    }
    @keyframes pulse { 0%,100%{transform:translate(0,0)scale(1);} 50%{transform:translate(10%,10%)scale(1.1);} }
    .hero-content { position: relative; z-index: 1; max-width: 800px; margin: 0 auto; }
    .hero h1 { font-size: 3rem; margin-bottom: 1rem; font-weight: 800; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }
    .hero p { font-size: 1.3rem; margin-bottom: 2.5rem; opacity: 0.95; }
    .hero-buttons { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .btn { display: inline-block; padding: 1rem 2.5rem; border-radius: 50px; font-weight: 700; transition: all 0.3s; font-size: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.2); text-decoration: none; }
    .btn-primary { background: white; color: #667eea; }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.3); }
    .btn-secondary { background: transparent; color: white; border: 2px solid white; }
    .btn-secondary:hover { background: white; color: #667eea; transform: translateY(-3px); }

    .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap: 2rem; margin: 4rem auto; max-width: 1200px; padding: 0 2rem; }
    .feature-card { text-align: center; padding: 2rem; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s; }
    .feature-card:hover { transform: translateY(-10px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    .feature-icon { font-size: 3.5rem; margin-bottom: 1rem; animation: bounce 2s infinite; }
    @keyframes bounce { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-10px);} }
    .section-title { text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #333; font-weight: 800; position: relative; padding-bottom: 1rem; max-width: 1200px; margin-left: auto; margin-right: auto; }
    .section-title::after { content:''; position:absolute; bottom:0; left:50%; transform:translateX(-50%); width:80px; height:4px; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); border-radius:2px; }

    .product-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:2rem; justify-items:center; max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
    .product-card { background:white; border-radius:15px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.1); transition:all 0.3s; color:inherit; text-decoration:none; width:100%; max-width:320px; }
    .product-card:hover { transform:translateY(-10px); box-shadow:0 15px 35px rgba(0,0,0,0.15); }

    .product-image { width:100%; height:300px; display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden; }
    .product-image img { width:auto; height:100%; max-width:100%; object-fit:cover; transition:transform 0.3s; display:block; margin:auto; }
    .product-card:hover .product-image img { transform:scale(1.1); }
    .gradient-1 { background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); }
    .gradient-2 { background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); }
    .gradient-3 { background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%); }
    .gradient-4 { background:linear-gradient(135deg,#43e97b 0%,#38f9d7 100%); }
    .gradient-5 { background:linear-gradient(135deg,#fa709a 0%,#fee140 100%); }
    .gradient-6 { background:linear-gradient(135deg,#30cfd0 0%,#330867 100%); }

    .product-badge { position:absolute; top:15px; right:15px; background:#ef4444; color:white; padding:0.5rem 1rem; border-radius:25px; font-weight:700; font-size:0.85rem; }
    .product-info { padding:1.5rem; text-align:center; }
    .product-category { display:inline-block; padding:0.3rem 0.8rem; background:#e0e7ff; color:#4338ca; border-radius:20px; font-size:0.8rem; font-weight:600; margin-bottom:0.8rem; }
    .product-name { font-size:1.3rem; font-weight:700; margin-bottom:0.8rem; color:#333; }
    .product-description { color:#666; font-size:0.9rem; margin-bottom:1rem; line-height:1.5; overflow:hidden; -webkit-line-clamp:2; -webkit-box-orient:vertical; display:-webkit-box; }
    .product-price { color:#667eea; font-size:1.5rem; font-weight:800; }
    .product-stock { display:inline-block; padding:0.3rem 0.8rem; background:#d1fae5; color:#065f46; border-radius:20px; font-size:0.8rem; font-weight:600; margin-top:0.5rem; }

    .cta-section { background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:white; text-align:center; padding:4rem 2rem; border-radius:20px; margin:4rem auto; position:relative; max-width: 1200px; }
    .cta-section::before { content:''; position:absolute; top:-50%; right:-50%; width:200%; height:200%; background:radial-gradient(circle,rgba(255,255,255,0.1) 0%,transparent 70%); animation:pulse 10s ease-in-out infinite; }
    .cta-content { position:relative; z-index:1; }
    .cta-section h2 { font-size:2.5rem; margin-bottom:1rem; font-weight:800; }
    .cta-section p { font-size:1.2rem; margin-bottom:2rem; opacity:0.95; }

    @media(max-width:768px){
        .hero h1{font-size:2rem;} .hero p{font-size:1.1rem;}
        .section-title{font-size:2rem;} .cta-section h2{font-size:1.8rem;}
        .btn{width:100%;max-width:300px;}
    }
</style>
@endsection

@section('content')
<div class="hero">
    <div class="hero-content">
        <h1>✨ Selamat Datang di Toko Baju KYSS</h1>
        <p>Menjual berbagai baju berkualitas tinggi dengan bahan lembut dan nyaman.</p>
        <div class="hero-buttons">
            <a href="{{ route('produk') }}" class="btn btn-primary">🛍️ Belanja Sekarang</a>
            <a href="{{ route('tentang') }}" class="btn btn-secondary">📖 Tentang Kami</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="features">
        <div class="feature-card"><div class="feature-icon">✨</div><h3 class="feature-title">Kualitas Premium</h3><p class="feature-description">Bahan pilihan lembut dan nyaman dipakai.</p></div>
        <div class="feature-card"><div class="feature-icon">🚚</div><h3 class="feature-title">Pengiriman Cepat</h3><p class="feature-description">Dikirim langsung ke alamat Anda dengan aman.</p></div>
        <div class="feature-card"><div class="feature-icon">💯</div><h3 class="feature-title">Harga Terjangkau</h3><p class="feature-description">Harga bersaing dengan kualitas terbaik.</p></div>
    </div>

    <h2 class="section-title">🔥 Produk Unggulan</h2>
    <div class="product-grid">
        @forelse($products as $index => $product)
        <a href="{{ route('produk.show', $product->id) }}" class="product-card">
            <div class="product-image gradient-{{ ($index % 6) + 1 }}">
                @if($product->image && file_exists(public_path('images/products/' . $product->image)))
                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}">
                @elseif($product->image && file_exists(public_path('storage/' . $product->image)))
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <img src="{{ asset('images/products/default.jpg') }}" alt="No Image">
                @endif
                @if($index === 0)
                    <span class="product-badge">🔥 TERLARIS</span>
                @endif
            </div>
            <div class="product-info">
                @if($product->category)
                    <span class="product-category">{{ $product->category }}</span>
                @endif
                <div class="product-name">{{ $product->name }}</div>
                @if($product->description)
                    <p class="product-description">{{ $product->description }}</p>
                @endif
                <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                @if(isset($product->stock) && $product->stock > 0)
                    <span class="product-stock">📦 Stok: {{ $product->stock }} pcs</span>
                @endif
            </div>
        </a>
        @empty
        <div style="grid-column: 1/-1; text-align:center; padding:3rem;">
            <p style="font-size:1.2rem; color:#666;">Produk akan segera hadir! 🎉</p>
        </div>
        @endforelse
    </div>

    @if($products->count() > 0)
    <div class="cta-section">
        <div class="cta-content">
            <h2>🎁 Jelajahi Koleksi Lengkap Kami</h2>
            <p>Temukan berbagai pilihan baju berkualitas dengan desain terkini</p>
            <a href="{{ route('produk') }}" class="btn btn-primary">Lihat Semua Produk →</a>
        </div>
    </div>
    @endif
</div>
@endsection