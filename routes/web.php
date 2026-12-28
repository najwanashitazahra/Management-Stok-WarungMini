
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Models\Barang;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dasboard
Route::get('/dashboard', function () {
    $totalProduk = Barang::count();
    $stokTersedia = Barang::sum('stok');

    return view('dashboard', compact('totalProduk', 'stokTersedia'));
})->middleware('auth')->name('dashboard');

// Barang
Route::middleware('auth')->group(function () {
    Route::get('/stok-menipis', [BarangController::class, 'stokMenipis'])
        ->name('barang.stok-menipis');

    Route::resource('barang', BarangController::class);
});

// Kategori
Route::middleware('auth')->group(function () {
    Route::resource('kategori', KategoriController::class)
        ->except('show')
        ->parameters(['kategori' => 'kategori']);
});
