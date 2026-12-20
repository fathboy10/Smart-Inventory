<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpiryController;
use App\Http\Controllers\LowStockController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Bahan Baku
    Route::get('/ingredients', [IngredientController::class, 'index']);
    Route::get('/ingredients/create', [IngredientController::class, 'create']);
    Route::post('/ingredients', [IngredientController::class, 'store']);
    Route::get('/ingredients/{id}/edit', [IngredientController::class, 'edit']);
    Route::put('/ingredients/{id}', [IngredientController::class, 'update']);
    Route::delete('/ingredients/{id}', [IngredientController::class, 'destroy']);

    // Stok Masuk
    Route::get('/batches', [BatchController::class, 'index']);
    Route::get('/batches/create', [BatchController::class, 'create']);
    Route::post('/batches', [BatchController::class, 'store']);

    // Stok Keluar
    Route::get('/stock-out/create', [StockOutController::class, 'create']);
    Route::post('/stock-out', [StockOutController::class, 'store']);
    Route::get('/stock-out', [StockOutController::class, 'index']);

    // Kedaluwarsa
    Route::get('/expiry', [ExpiryController::class, 'index']);

    // Stok Minimum
    Route::get('/low-stock', [LowStockController::class, 'index']);

    // Kategori - khusus Admin
    Route::middleware(['role:admin'])->group(function () {

        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/create', [CategoryController::class, 'create']);
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    });

});

require __DIR__.'/auth.php';

Route::get('/ingredients', [IngredientController::class, 'index']);

Route::get('/ingredients/create', [IngredientController::class, 'create']);
Route::post('/ingredients', [IngredientController::class, 'store']);

Route::get('/ingredients/{id}/edit', [IngredientController::class, 'edit']);
Route::put('/ingredients/{id}', [IngredientController::class, 'update']);

Route::delete('/ingredients/{id}', [IngredientController::class, 'destroy']);

Route::get('/batches', [BatchController::class, 'index']);
Route::get('/batches/create', [BatchController::class, 'create']);
Route::post('/batches', [BatchController::class, 'store']);

Route::get('/stock-out/create', [StockOutController::class, 'create']);
Route::post('/stock-out', [StockOutController::class, 'store']);
Route::get('/stock-out', [StockOutController::class, 'index']);

Route::get('/expiry', [ExpiryController::class, 'index']);

Route::get('/low-stock', [LowStockController::class, 'index']);