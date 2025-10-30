@extends('layouts.app')

@section('styles')
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-align: center;
        padding: 4rem 2rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 15s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(10%, 10%) scale(1.1); }
    }
    
    .page-header h1 {
        font-size: 3rem;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
        font-weight: 800;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .page-header p {
        font-size: 1.2rem;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }
    
    .about-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    
    .about-section {
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        transition: all 0.3s;
    }
    
    .about-section:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    
    .about-section h2 {
        color: #667eea;
        margin-bottom: 1.5rem;
        font-size: 2rem;
        font-weight: 700;
        position: relative;
        padding-bottom: 0.8rem;
    }
    
    .about-section h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }
    
    .about-section p {
        line-height: 1.8;
        color: #555;
        margin-bottom: 1rem;
        font-size: 1.05rem;
    }
    
    .about-section p strong {
        color: #667eea;
        font-weight: 700;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }
    
    .info-item {
        text-align: center;
        padding: 2rem 1.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .info-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .info-item .icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        animation: bounce 2s infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .info-item .label {
        font-size: 0.95rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }
    
    .info-item .value {
        font-size: 1.1rem;
        font-weight: bold;
        line-height: 1.5;
    }
    
    .features-list {
        display: grid;
        gap: 1rem;
        margin-top: 1rem;
    }
    
    .feature-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9ff;
        border-radius: 10px;
        transition: all 0.3s;
    }
    
    .feature-item:hover {
        background: #eef2ff;
        transform: translateX(5px);
    }
    
    .feature-icon {
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    @media(max-width: 768px) {
        .page-header h1 { font-size: 2rem; }
        .page-header { padding: 3rem 1.5rem; }
        .about-section { padding: 1.5rem; }
        .about-section h2 { font-size: 1.5rem; }
        .info-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>✨ Tentang Toko KYSS</h1>
    <p>Mengenal lebih dekat dengan kami</p>
</div>

<div class="about-content">
    <div class="about-section">
        <h2>🏪 Toko Baju KYSS</h2>
        <p>{{ $shop_info['description'] }}</p>
        <p>
            Toko Baju KYSS (Kari, Yasa, Susila, Sudarma) telah berdiri dengan komitmen untuk memberikan 
            produk fashion berkualitas tinggi kepada pelanggan kami. Kami telah melayani ribuan pelanggan 
            dengan produk berkualitas tinggi dan pelayanan terbaik. Kepuasan Anda adalah prioritas utama kami.
        </p>
        <p>
            Dengan pengalaman bertahun-tahun di industri fashion, kami memahami kebutuhan dan selera 
            pelanggan kami. Setiap produk dipilih dengan cermat untuk memastikan kualitas dan gaya yang terbaik.
        </p>
    </div>

    <div class="about-section">
        <h2>⭐ Kenapa Memilih Kami?</h2>
        <div class="features-list">
            <div class="feature-item">
                <div class="feature-icon">✨</div>
                <div>
                    <strong>Kualitas Terjamin</strong>
                    <p style="margin: 0.3rem 0 0 0; color: #666;">Semua produk telah melewati quality control ketat untuk memastikan kepuasan Anda</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💰</div>
                <div>
                    <strong>Harga Terjangkau</strong>
                    <p style="margin: 0.3rem 0 0 0; color: #666;">Harga kompetitif tanpa mengorbankan kualitas produk yang kami tawarkan</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">👕</div>
                <div>
                    <strong>Koleksi Lengkap</strong>
                    <p style="margin: 0.3rem 0 0 0; color: #666;">Berbagai pilihan untuk semua gaya dan kebutuhan fashion Anda</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <div>
                    <strong>Pengiriman Cepat</strong>
                    <p style="margin: 0.3rem 0 0 0; color: #666;">Kami pastikan pesanan Anda sampai tepat waktu dengan packaging yang aman</p>
                </div>
            </div>
        </div>
    </div>

    <div class="about-section">
        <h2>📞 Hubungi Kami</h2>
        <p>Jangan ragu untuk menghubungi kami jika ada pertanyaan atau butuh bantuan!</p>
        <div class="info-grid">
            <div class="info-item">
                <div class="icon">📍</div>
                <div class="label">Alamat</div>
                <div class="value">Jl. Keriyasa No. 4<br>Bali, Indonesia</div>
            </div>
            <div class="info-item">
                <div class="icon">📞</div>
                <div class="label">Telepon</div>
                <div class="value">081523568931</div>
            </div>
            <div class="info-item">
                <div class="icon">✉️</div>
                <div class="label">Email</div>
                <div class="value">info@tokobajuKYSS.com</div>
            </div>
        </div>
    </div>
</div>

<div style="height: 3rem;"></div>
@endsection