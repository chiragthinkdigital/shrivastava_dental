<?php

use App\Http\Controllers\Admin\InstagramReelController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/privacy-policy', 'pages.legal.privacy-policy')->name('privacy-policy');
Route::view('/terms-and-conditions', 'pages.legal.terms-and-conditions')->name('terms-and-conditions');

Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware(['guest', 'throttle:login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-reels'])->group(function (): void {
    Route::redirect('/', '/admin/reels')->name('index');
    Route::resource('reels', InstagramReelController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->only(['index', 'edit', 'update']);
});
