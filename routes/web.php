<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SnippetController;
use App\Http\Controllers\Admin\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});


Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('admin.dashboard');

    Route::prefix('/management')->name('admin.')->group(function () {

        Route::resource('admins', AdminController::class)->parameters(['admins' => 'user']);
        Route::resource('categories', CategoryController::class);

        Route::resource('tags',TagController::class);
        Route::resource('languages',LanguageController::class);
        Route::resource('snippets',SnippetController::class);

        Route::get('/snippets/{snippet}/download',[SnippetController::class,'download'])->name('snippets.download');

        Route::get('/orders', [OrderController::class,'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class,'show'])->name('orders.show');

    });
});


Route::get('/login', [AuthController::class,'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class,'sendOtp'])->name('login.send');

Route::get('/otp', [AuthController::class,'showOtpForm'])->name('otp.form');
Route::post('/otp', [AuthController::class,'verifyOtp'])->name('otp.verify');

Route::post('/logout', [AuthController::class,'logout'])->name('logout');



