<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SnippetController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/request-otp', [AuthController::class, 'requestOtp'])->name('api.login.send');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('api.login.verify');
});

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')
    ->apiResource('snippets', SnippetController::class);

Route::middleware('auth:sanctum')
    ->get('/snippets/{snippet}/download', [SnippetController::class, 'download'])->name('snippets.download');

Route::middleware('auth:sanctum')->prefix('profile')->group(function () {
   Route::get('/',[ProfileController::class, 'show'])->name('profile');
   Route::put('/',[ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware('auth:sanctum')->prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'show'])->name('cart');
    Route::post('/add/{snippet}', [CartController::class, 'add'])->name('snippets.add.cart');
    Route::delete('/remove/{item}', [CartController::class, 'removeItem'])->name('cart.remove.item');
});

Route::middleware('auth:sanctum')->prefix('favorites')->group(function () {
    Route::get('/', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/add/{snippet}', [FavoriteController::class, 'addToFavorites'])->name('favorites.add');
    Route::delete('/remove/{snippet}', [FavoriteController::class, 'removeFromFavorites'])->name('favorites.remove');
});


Route::middleware('auth:sanctum')->prefix('orders')->group(function () {
    Route::get('/',[OrderController::class, 'index']);
    Route::get('/{order}',[OrderController::class, 'show']);
    Route::get('/{order}/items/{item}',[OrderItemController::class,'show']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cart/checkout', [PaymentController::class, 'initiate']);

});
Route::get('orders/{order}/payment/verify', [PaymentController::class, 'verify']);
