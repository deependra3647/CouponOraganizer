<?php

use App\Http\Controllers\Api\CouponApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API — session-authenticated (same browser session / cookie)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth.session'])->prefix('v1')->name('api.')->group(function () {
    Route::get('/coupons', [CouponApiController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [CouponApiController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [CouponApiController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [CouponApiController::class, 'destroy'])->name('coupons.destroy');
    Route::get('/coupons/category/{category}', [CouponApiController::class, 'byCategory'])->name('coupons.by-category');
});
