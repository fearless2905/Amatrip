<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LandingPageController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE (PUBLIC - TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingPageController::class, 'index'])->name('lp');
Route::get('/tour', [LandingPageController::class, 'tour'])->name('tour');
Route::get('/about', [LandingPageController::class, 'about'])->name('about');
Route::get('/blog', [LandingPageController::class, 'blog'])->name('blog');
Route::get('/blog/{blog}', [LandingPageController::class, 'showblog'])->name('showblog');
Route::get('/Category/{category}', [LandingPageController::class, 'showByCategory'])->name('kategori');
Route::get('/tags/{tag}', [LandingPageController::class, 'filterByTag'])->name('tags');
Route::get('/search', [LandingPageController::class, 'search'])->name('search');
Route::get('/search/ajax', [LandingPageController::class, 'liveSearch'])->name('search.ajax');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION (WAJIB TANPA ROLE)
|--------------------------------------------------------------------------
*/
Auth::routes(['verify' => true]);

/*
|--------------------------------------------------------------------------
| REDIRECT SETELAH LOGIN (SMART REDIRECT)
|--------------------------------------------------------------------------
*/
Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| CUSTOMER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {

    Route::get('/', [CustomerController::class, 'index'])->name('index');
    Route::get('/wisata/{wisata}', [CustomerController::class, 'tampilkan'])->name('show');
    Route::get('/explore', [CustomerController::class, 'explore'])->name('explore');
    Route::get('/order', [CustomerController::class, 'summary'])->name('summary');

    Route::get('/kategori/{kategori}', [CustomerController::class, 'filterByCategory'])->name('wisata.filter');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');

    Route::get('/invoice/{id}', [OrderController::class, 'invoice'])->name('invoice');
    Route::get('/history', [OrderController::class, 'history'])->name('history');

    Route::get('/ulasan/{wisataId}/{orderId}', [UlasanController::class, 'create'])->name('ulasan');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

    Route::get('/profil', [CustomerController::class, 'profil'])->name('profile');
    Route::get('/search', [CustomerController::class, 'search'])->name('search');

    Route::put('/updatePassword', [CustomerController::class, 'updatePassword'])->name('password.update');
    Route::put('/update/{id}', [CustomerController::class, 'updateprofil'])->name('updateprofil');

    Route::post('/image-profile', [ProfileController::class, 'editImage'])->name('upload-image');
    Route::delete('/image-remove', [ProfileController::class, 'removeImage'])->name('remove-image');
});


/*
|--------------------------------------------------------------------------
| SUPERADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {

    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);

    Route::get('/filterOrders', [UserController::class, 'filterOrders'])->name('report');
    Route::get('/export-orders', [UserController::class, 'exportCsv'])->name('export');
});


/*
|--------------------------------------------------------------------------
| VENDOR AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {

    Route::get('/home', [VendorController::class, 'index'])->name('index');

    Route::get('/produk', [VendorController::class, 'produk'])->name('produk');
    Route::get('/add', [WisataController::class, 'create'])->name('create');
    Route::post('/store', [WisataController::class, 'store'])->name('store');

    Route::get('/wisata/{wisata}', [WisataController::class, 'tampilkan'])->name('show');
    Route::get('/edit/{id}', [WisataController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [WisataController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [WisataController::class, 'destroy'])->name('destroy');

    Route::get('/pesanan', [VendorController::class, 'pesanan'])->name('pesanan');
    Route::get('/filterOrders', [VendorController::class, 'filterOrders'])->name('report');

    Route::get('/profil', [VendorController::class, 'profil'])->name('profil');

    Route::get('/artikel', [BlogController::class, 'index'])->name('artikel');
    Route::get('/tambah-artikel', [BlogController::class, 'create'])->name('tambahartikel');
    Route::post('/artikel/store', [BlogController::class, 'store'])->name('storeartikel');
});
