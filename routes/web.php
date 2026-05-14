<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderProductController as AdminOrderProductController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/category/{id}', [HomeController::class, 'category'])->name('category');
Route::get('/search', [HomeController::class, 'search'])->name('search');

Route::get('/product/{id}', [HomeController::class, 'product'])->name('product');

Route::get('/cart', [CartController::class, 'index'])->name('cart');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');

Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::post('/login', [HomeController::class, 'authenticate'])->name('login.submit');
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');

Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::post('/register', [HomeController::class, 'registerSubmit'])->name('register.submit');


Route::get('/shop', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('welcome');
});
Route::get('/contact', function () {
    return view('welcome');
});
Route::post('/post',function(){
    echo 'Method post';
});
Route::put('/put',function(){
    return 'Method put';
});
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('products', AdminProductController::class)->except(['show'])->names('admin.products');
    Route::resource('users', AdminUserController::class)->except(['show'])->names('admin.users');
    Route::resource('orderproducts', AdminOrderProductController::class)->except(['show'])->names('admin.orderproducts');
});
// Route::resource('users',UsersController::class);
Route::resource('categories',CategoryController::class);
// Route::resource('products',ProductController::class);
Route::resource('orers',OrderController::class);
Route::resource('orderproducts',OrderProductController::class);