<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    if (!auth()->check()) return redirect('/login');
    $ordersCount = App\Models\Order::where('seller_id', auth()->id())->count();
    $totalRevenue = App\Models\Order::where('seller_id', auth()->id())->sum('price');
    $productsCount = App\Models\Product::where('user_id', auth()->id())->count();
    return view('dashboard', compact('ordersCount', 'totalRevenue', 'productsCount'));
})->name('dashboard');

Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->middleware('auth');
Route::get('/products/create', [App\Http\Controllers\ProductController::class, 'create'])->middleware('auth');
Route::post('/products', [App\Http\Controllers\ProductController::class, 'store'])->middleware('auth');
Route::delete('/products/{product}', [App\Http\Controllers\ProductController::class, 'destroy'])->middleware('auth');

Route::get('/discover', [App\Http\Controllers\ShopController::class, 'index']);
Route::get('/shop/{username}', [App\Http\Controllers\ShopController::class, 'show']);

Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index'])->middleware('auth');
Route::get('/products/{product}/buy', [App\Http\Controllers\OrderController::class, 'create'])->middleware('auth');
Route::post('/products/{product}/buy', [App\Http\Controllers\OrderController::class, 'store'])->middleware('auth');