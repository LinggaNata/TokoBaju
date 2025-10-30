@extends('layouts.app')

@section('styles')
<style>
    .page-header {
        margin-bottom: 2rem;
    }
    
    .page-header h1 {
        font-size: 2rem;
        color: #333;
        margin-bottom: 0.5rem;
    }
    
    .breadcrumb {
        color: #666;
    }
    
    .breadcrumb a {
        color: #667eea;
        text-decoration: none;
    }
    
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 500;
    }
    
    .form-group label .required {
        color: red;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #2a2a69ff;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
    }
    
    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .error {
        color: #f5576c;
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .btn {
        padding: 0.8rem 2rem;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: opacity 0.3s;
    }
    
    .btn:hover {
        opacity: 0.9;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <h1>➕ Tambah Produk Baru</h1>
        <p class="breadcrumb">
            <a href="{{ route('products.index') }}">Kelola Produk</a> / Tambah Produk
        </p>
    </div>

    <div class="form-container">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name">
                    Nama Produk <span class="required">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       placeholder="Contoh: Kemeja Batik Premium"
                       required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="category">
                    Kategori <span class="required">*</span>
                </label>
                <select id="category" name="category" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Kemeja" {{ old('category') == 'Kemeja' ? 'selected' : '' }}>Kemeja</option>
                    <option value="Kaos" {{ old('category') == 'Kaos' ? 'selected' : '' }}>Kaos</option>
                    <option value="Dress" {{ old('category') == 'Dress' ? 'selected' : '' }}>Dress</option>
                    <option value="Celana" {{ old('category') == 'Celana' ? 'selected' : '' }}>Celana</option>
                    <option value="Rok" {{ old('category') == 'Rok' ? 'selected' : '' }}>Rok</option>
                    <option value="Jaket" {{ old('category') == 'Jaket' ? 'selected' : '' }}>Jaket</option>
                </select>
                @error('category')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">
                    Harga (Rp) <span class="required">*</span>
                </label>
                <input type="number" 
                       id="price" 
                       name="price" 
                       value="{{ old('price') }}" 
                       placeholder="150000"
                       min="0"
                       step="1000"
                       required>
                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="stock">
                    Stok <span class="required">*</span>
                </label>
                <input type="number" 
                       id="stock" 
                       name="stock" 
                       value="{{ old('stock') }}" 
                       placeholder="50"
                       min="0"
                       required>
                @error('stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">
                    Deskripsi
                </label>
                <textarea id="description" 
                          name="description" 
                          placeholder="Deskripsi produk...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">
                    Gambar Produk
                </label>
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept="image/*">
                <small style="color: #666;">Format: JPG, PNG, GIF (Max: 2MB)</small>
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">❌ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection