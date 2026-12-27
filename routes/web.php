
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;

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

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Barang
Route::middleware('auth')->group(function () {
    Route::resource('barang', BarangController::class);
});

// Kategori
Route::middleware('auth')->group(function () {
    Route::resource('kategori', KategoriController::class)
        ->except('show')
        ->parameters(['kategori' => 'kategori']);
});
