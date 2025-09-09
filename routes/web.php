<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminDashboardController;

// ✅ Halaman Home (bisa dilihat semua, termasuk guest)
Route::get('/', function () {
    return view('welcome');
})->name('welcomes');

Route::get('/Rekomendasi_Resep', function () {
    return view('resep');
})->name('reseps');

Route::get('/Artikel', function () {
    return view('artikel');
})->name('artikels');

Route::get('/Produk', function () {
    return view('produk');
})->name('produks');

Route::get('/User/Resep', function () {
    return view('user.resep');
})->middleware(['auth', 'verified'])->name('user.resep');


Route::get('/home', [UserDashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('home');


// Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
// Route::post('/login', [AuthenticatedSessionController::class, 'store']);
// Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// ✅ Halaman resep publik (hanya index & detail resep, bisa untuk semua user login)
Route::resource('recipes', RecipeController::class)->only(['index', 'show']);

// ✅ Halaman kategori resep
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// =====================================================
// ✅ Area User (harus login dengan role user)
// =====================================================
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/unggah-resep', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/unggah-resep', [RecipeController::class, 'store'])->name('recipes.store');
});

// =====================================================
// ✅ Area Admin (harus login dengan role admin)
// =====================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('recipes', RecipeController::class);   // CRUD resep
    Route::resource('categories', CategoryController::class); // CRUD kategori
    // Tambah nanti kalau ada artikel / kelola website
});

// =====================================================
// ✅ Auth route (login, register, forgot password, dll)
// =====================================================
require __DIR__ . '/auth.php';
