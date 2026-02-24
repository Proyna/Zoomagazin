<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Auth::routes();

Route::get('/', [App\Http\Controllers\WebController::class, 'glavka'])->name('glavka');


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/home/profile', [App\Http\Controllers\HomeController::class, 'updateProfile'])->name('home.profile.update');
Route::get('/catalog', [App\Http\Controllers\WebController::class, 'catalog'])->name('catalog');
Route::get('/company', [App\Http\Controllers\WebController::class, 'company'])->name('company');
Route::get('/cart', [App\Http\Controllers\WebController::class, 'cart'])->name('cart');
Route::post('/cart/add/{id}', [App\Http\Controllers\WebController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/decrease/{id}', [App\Http\Controllers\WebController::class, 'decreaseCartItem'])->name('cart.decrease');
Route::post('/cart/remove/{id}', [App\Http\Controllers\WebController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/clear', [App\Http\Controllers\WebController::class, 'clearCart'])->name('cart.clear');
Route::post('/cart/order', [App\Http\Controllers\WebController::class, 'placeOrder'])->name('cart.order');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
	Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('index');

	Route::get('/products', [App\Http\Controllers\AdminController::class, 'products'])->name('products.index');
	Route::post('/products', [App\Http\Controllers\AdminController::class, 'storeProduct'])->name('products.store');
	Route::post('/products/{id}/update', [App\Http\Controllers\AdminController::class, 'updateProduct'])->name('products.update');
	Route::post('/products/{id}/delete', [App\Http\Controllers\AdminController::class, 'deleteProduct'])->name('products.delete');

	Route::get('/slides', [App\Http\Controllers\AdminController::class, 'slides'])->name('slides.index');
	Route::post('/slides', [App\Http\Controllers\AdminController::class, 'storeSlide'])->name('slides.store');
	Route::post('/slides/{id}/update', [App\Http\Controllers\AdminController::class, 'updateSlide'])->name('slides.update');
	Route::post('/slides/{id}/delete', [App\Http\Controllers\AdminController::class, 'deleteSlide'])->name('slides.delete');

	Route::get('/showcase', [App\Http\Controllers\AdminController::class, 'showcase'])->name('showcase.index');
	Route::post('/showcase', [App\Http\Controllers\AdminController::class, 'storeShowcaseItem'])->name('showcase.store');
	Route::post('/showcase/{id}/update', [App\Http\Controllers\AdminController::class, 'updateShowcaseItem'])->name('showcase.update');
	Route::post('/showcase/{id}/delete', [App\Http\Controllers\AdminController::class, 'deleteShowcaseItem'])->name('showcase.delete');

	Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('orders.index');
	Route::get('/orders/{id}', [App\Http\Controllers\AdminController::class, 'orderShow'])->name('orders.show');
	Route::post('/orders/{id}/delete', [App\Http\Controllers\AdminController::class, 'deleteOrder'])->name('orders.delete');
});
