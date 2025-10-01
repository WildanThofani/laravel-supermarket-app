<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ItemController::class, 'index'] )->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/cart', [CartController::class,  'index'] )->middleware(['auth', 'verified'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->middleware(['auth', 'verified'] )->name('cart.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
