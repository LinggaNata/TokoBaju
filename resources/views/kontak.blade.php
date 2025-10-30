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
        margin-bottom: 0.8rem;
        position: relative;
        z-index: 1;
        font-weight: 800;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .page-header p {
        color: white;
        font-size: 1.2rem;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }
    
    .contact-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        align-items: start;
    }
    
    .contact-form {
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }
    
    .contact-form:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    
    .form-title {
        color: #667eea;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.8rem;
    }
    
    .form-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.9rem 1rem;
        border: 2px solid #e0e7ff;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
        font-family: inherit;
    }
    
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-group textarea {
        resize: vertical;
        min-height: 130px;
    }
    
    .btn-submit {
        width: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .btn-submit:active {
        transform: translateY(0);
    }
    
    .contact-info-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .contact-info {
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }
    
    .contact-info:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    
    .contact-info h3 {
        color: #667eea;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        font-weight: 700;
    }
    
    .info-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        margin-bottom: 0.8rem;
        background: #f8f9ff;
        border-radius: 10px;
        transition: all 0.3s;
    }
    
    .info-item:hover {
        background: #eef2ff;
        transform: translateX(5px);
    }
    
    .info-item:last-child {
        margin-bottom: 0;
    }
    
    .info-icon {
        font-size: 1.8rem;
        flex-shrink: 0;
    }
    
    .info-text {
        color: #555;
        font-size: 1rem;
        line-height: 1.5;
    }
    
    .info-text strong {
        display: block;
        color: #333;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    
    .map-container {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        text-align: center;
    }
    
    .map-container h3 {
        color: #667eea;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        font-weight: 700;
    }
    
    .map-placeholder {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem;
        border-radius: 10px;
        font-size: 3rem;
    }
    
    @media(max-width: 968px) {
        .contact-container {
            grid-template-columns: 1fr;
        }
        
        .page-header h1 {
            font-size: 2rem;
        }
        
        .page-header {
            padding: 3rem 1.5rem;
        }
        
        .contact-form,
        .contact-info,
        .map-container {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>📞 Hubungi Kami</h1>
    <p>Punya pertanyaan? Kami siap membantu Anda!</p>
</div>

<div class="contact-container">
    <div>
        <div class="contact-form">
            <h2 class="form-title">💬 Kirim Pesan</h2>
            <form action="#" method="POST">
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="email@contoh.com" required>
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="tel" id="phone" name="phone" placeholder="08xx-xxxx-xxxx">
                </div>

                <div class="form-group">
                    <label for="subject">Subjek</label>
                    <input type="text" id="subject" name="subject" placeholder="Judul pesan Anda" required>
                </div>

                <div class="form-group">
                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" placeholder="Tulis pesan Anda di sini..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">Kirim Pesan ✉️</button>
            </form>
        </div>
    </div>

    <div class="contact-info-wrapper">
        <div class="contact-info">
            <h3>📍 Informasi Kontak</h3>
            <div class="info-item">
                <div class="info-icon">📍</div>
                <div class="info-text">
                    <strong>Alamat</strong>
                    Jl. Keriyasa No. 4, Bali, Indonesia
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">📞</div>
                <div class="info-text">
                    <strong>Telepon</strong>
                    081523568931
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">✉️</div>
                <div class="info-text">
                    <strong>Email</strong>
                    info@tokobajuKYSS.com
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">⏰</div>
                <div class="info-text">
                    <strong>Jam Operasional</strong>
                    Senin - Sabtu: 09.00 - 18.00 WIB
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<div style="height: 3rem;"></div>
@endsection