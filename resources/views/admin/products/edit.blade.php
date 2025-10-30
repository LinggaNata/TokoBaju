@extends('layouts.app')

@section('styles')
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .form-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .form-header h2 {
        color: #333;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 600;
    }
    
    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
    }
    
    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    .image-preview {
        margin-top: 1rem;
        border: 2px dashed #e5e7eb;
        border-radius: 8px;
        padding: 1rem;
        text-align: center;
    }
    
    .image-preview img {
        max-width: 300px;
        max-height: 300px;
        border-radius: 8px;
        margin-top: 1rem;
    }
    
    .current-image {
        margin-bottom: 1rem;
    }
    
    .current-image img {
        max-width: 200px;
        border-radius: 8px;
        border: 2px solid #e5e7eb;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #e5e7eb;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 1rem;
        transition: all 0.3s;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        flex: 1;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .btn-secondary {
        background: #6b7280;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #4b5563;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="form-container">
        <div class="form-header">
            <h2>✏️ Edit Produk</h2>
        </div>
        
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Nama Produk *</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $product->name) }}" 
                       required>
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="category">Kategori *</label>
                <input type="text" 
                       id="category" 
                       name="category" 
                       value="{{ old('category', $product->category) }}" 
                       placeholder="Contoh: Kaos, Kemeja, Celana, Dress"
                       required>
                @error('category')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="price">Harga (Rp) *</label>
                <input type="number" 
                       id="price" 
                       name="price" 
                       value="{{ old('price', $product->price) }}" 
                       min="0" 
                       step="1000"
                       required>
                @error('price')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="stock">Stok *</label>
                <input type="number" 
                       id="stock" 
                       name="stock" 
                       value="{{ old('stock', $product->stock) }}" 
                       min="0" 
                       required>
                @error('stock')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" 
                          name="description" 
                          placeholder="Deskripsikan produk Anda...">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="image">Gambar Produk</label>
                
                @if($product->image)
                    <div class="current-image">
                        <p style="margin-bottom: 0.5rem; color: #666;">Gambar saat ini:</p>
                        <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                @endif
                
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept="image/*">
                <p style="color: #666; font-size: 0.875rem; margin-top: 0.5rem;">
                    Upload gambar baru jika ingin mengubah (JPG, PNG, GIF, max 2MB)
                </p>
                @error('image')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-actions">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    ← Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    💾 Update Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection