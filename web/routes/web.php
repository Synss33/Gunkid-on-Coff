<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CoffeeShopController as AdminCoffeeShopController;
use App\Http\Controllers\Admin\CoffeeShopResearchController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\CoffeeShopController;
use App\Http\Controllers\CoffeeShopReviewController;
use App\Http\Controllers\RecommendationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('rekomendasi', [RecommendationController::class, 'create'])->name('recommendations.create');
Route::post('rekomendasi', [RecommendationController::class, 'store'])->middleware('throttle:recommendations')->name('recommendations.store');
Route::get('jelajah', [CoffeeShopController::class, 'index'])->name('coffee-shops.index');
Route::get('kedai/{coffeeShop:slug}', [CoffeeShopController::class, 'show'])->name('coffee-shops.show');
Route::post('kedai/{coffeeShop:slug}/ulasan', [CoffeeShopReviewController::class, 'store'])->middleware('throttle:reviews')->name('coffee-shops.reviews.store');
Route::view('metode', 'method')->name('method');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('coffee-shops', AdminCoffeeShopController::class)->except(['show'])->names('coffee-shops');
        Route::get('coffee-shops/{coffeeShop}/research', [CoffeeShopResearchController::class, 'edit'])->name('coffee-shops.research.edit');
        Route::put('coffee-shops/{coffeeShop}/research', [CoffeeShopResearchController::class, 'update'])->name('coffee-shops.research.update');
        Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
    });
    Route::post('logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
});
