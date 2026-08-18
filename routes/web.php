<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTES / ROUTING WEB
|--------------------------------------------------------------------------
| File ini adalah "peta jalan" aplikasi. Setiap URL yang dikunjungi
| pengguna akan dicocokkan dengan route di sini, lalu diteruskan ke
| controller yang sesuai.
|
| Contoh:
|   - Pengguna membuka http://localhost:8000/login
|   - Laravel mencocokkan dengan Route::get('/login', ...)
|   - Lalu memanggil method showLogin() di AuthController
|--------------------------------------------------------------------------
*/

// ============================================================
// ROUTE HALAMAN UTAMA (HOME)
// ============================================================
// Route GET "/" (halaman awal) menampilkan view 'welcome'.
// Route ini menggunakan closure (fungsi anonim) langsung,
// tanpa melalui controller, karena hanya menampilkan halaman statis.
Route::get('/', function () {
    return view('welcome');
});

// ============================================================
// ROUTE UNTUK TAMU (BELUM LOGIN) — middleware: guest
// ============================================================
// Middleware 'guest' artinya route di dalam group ini HANYA bisa
// diakses oleh pengguna yang BELUM login. Jika pengguna sudah login
// lalu mencoba membuka /login atau /register, mereka akan otomatis
// dialihkan ke halaman dashboard.
Route::middleware('guest')->group(function () {

    // Menampilkan halaman form login (GET /login)
    // -> memanggil method showLogin() di AuthController
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // Memproses data login yang dikirim dari form (POST /login)
    // -> memanggil method login() di AuthController
    // -> name('login.attempt') dipakai sebagai target action form
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Menampilkan halaman form registrasi (GET /register)
    // -> memanggil method showRegister() di AuthController
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    // Memproses data registrasi dari form (POST /register)
    // -> memanggil method register() di AuthController
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
});

// ============================================================
// ROUTE UNTUK PENGGUNA YANG SUDAH LOGIN — middleware: auth
// ============================================================
// Middleware 'auth' artinya route di dalam group ini HANYA bisa
// diakses oleh pengguna yang SUDAH login. Jika belum login,
// mereka akan dialihkan ke halaman login.
Route::middleware('auth')->group(function () {

    // Menampilkan beranda toko online (GET /dashboard)
    // -> memanggil method index() di ProductController
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');

    // Menambahkan produk baru (POST /products)
    // -> memanggil method store() di ProductController
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    // Membeli produk (POST /products/{product}/buy)
    // -> memanggil method buy() di ProductController
    Route::post('/products/{product}/buy', [ProductController::class, 'buy'])->name('products.buy');

    // Mengedit/memperbarui produk (PUT /products/{product})
    // -> memanggil method update() di ProductController
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

    // Menghapus produk (DELETE /products/{product})
    // -> memanggil method destroy() di ProductController
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Menampilkan halaman riwayat aktivitas produk (GET /activities)
    // -> memanggil method activities() di ProductController
    Route::get('/activities', [ProductController::class, 'activities'])->name('activities');

    // Menampilkan halaman bantuan/panduan (GET /help)
    // -> memanggil method index() di HelpController
    Route::get('/help', [HelpController::class, 'index'])->name('help');

    // Menampilkan halaman profil (GET /profile)
    // -> memanggil method showProfile() di AuthController
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');

    // Memproses pembaruan data profil (PUT /profile)
    // -> memanggil method updateProfile() di AuthController
    // -> method PUT dipakai karena ini operasi UPDATE data
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Memproses pembaruan password (PUT /profile/password)
    // -> memanggil method updatePassword() di AuthController
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Memproses logout (POST /logout)
    // -> memanggil method logout() di AuthController
    // -> method POST dipakai (bukan GET) demi keamanan,
    //    karena logout mengubah state sesi pengguna
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});