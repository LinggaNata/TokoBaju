<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIC
|--------------------------------------------------------------------------
*/

// 🏠 Halaman Home
Route::get('/', function () {
    $products = Product::latest()->take(6)->get();
    return view('home', compact('products'));
})->name('home');

// 🛍️ Halaman Katalog Produk (public)
Route::get('/produk', [ProductController::class, 'showPublic'])->name('produk');

// ⚠️ Route "create" HARUS di atas "/produk/{id}" agar tidak bentrok
Route::get('/produk/create', [ProductController::class, 'create'])->name('produk.create');

// 🔎 Detail Produk (public)
Route::get('/produk/{id}', function ($id) {
    $product = Product::findOrFail($id);
    return view('admin.products.show', compact('product')); // ✅ FIXED: pakai show.blade.php di folder admin/products
})->name('produk.show');

// ℹ️ Halaman Tentang Kami
Route::get('/tentang', function () {
    $shop_info = [
        'name' => 'Toko Baju KYSS',
        'description' => 'Toko Baju KYSS (Kari, Yasa, Susila, Sudarma) menyediakan koleksi fashion berkualitas tinggi dengan harga terjangkau dan desain terkini.',
        'address' => 'Jl. Keriyasa No. 4, Bali',
        'phone' => '081523568931',
        'email' => 'info@tokobajuKYSS.com'
    ];

    return view('tentang', [
        'title' => 'Tentang Kami',
        'shop_info' => $shop_info
    ]);
})->name('tentang');

// 📞 Halaman Kontak
Route::get('/kontak', function () {
    return view('kontak', [
        'title' => 'Hubungi Kami'
    ]);
})->name('kontak');


/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN (CRUD)
|--------------------------------------------------------------------------
*/

// 🧰 CRUD Produk untuk Admin
Route::resource('products', ProductController::class);
