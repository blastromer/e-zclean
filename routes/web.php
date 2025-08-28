<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebsiteController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [WebsiteController::class, 'showHome']);
Route::get('/func/validateZipCodeAjax', [WebsiteController::class, 'validateZipCodeAjax']);
Route::get('/func/validateCouponAjax', [WebsiteController::class, 'validateCouponAjax']);
Route::get('/func/fetchServicePriceAjax', [WebsiteController::class, 'fetchServicePriceAjax']);
Route::get('/func/validateZipCodeSubmit', [WebsiteController::class, 'validateZipCodeSubmit']);
Route::get('/getNYZipCodes', [WebsiteController::class, 'getNYZipCodes']);
Route::post('/uploadZipCodes', [ImportController::class, 'uploadZipCodes']);
Route::get('/book-service', [WebsiteController::class, 'showBookServicePage']);
Route::post('/book-service', [WebsiteController::class, 'proceedToBooking']);
Route::post('/checkout', [WebsiteController::class, 'checkout']);
Route::post('/checkout-p2', [WebsiteController::class, 'checkoutPage2']);
Route::post('/checkout-p3', [WebsiteController::class, 'checkoutPage3']);

Route::get('/pages/{page}', [WebsiteController::class, 'showChosenPage']);

Route::get('/seed-addons', [AdminController::class, 'seedAddOns']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
