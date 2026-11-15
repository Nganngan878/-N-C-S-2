<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Staff\LoginController as StaffLoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/dang-ky', [RegisterController::class, 'create'])->name('dang-ky');
    Route::post('/dang-ky', [RegisterController::class, 'store']);
    Route::get('/dang-nhap', fn () => view('auth.dang-nhap'))->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'store']);

    Route::get('/nhan-vien/dang-nhap', [StaffLoginController::class, 'create'])
        ->name('nhan-vien.login');
    Route::post('/nhan-vien/dang-nhap', [StaffLoginController::class, 'store'])
        ->name('nhan-vien.login.post');
});

Route::get('/', fn () => auth()->check()
    ? view('auth.home')
    : redirect()->route('login'))
    ->name('trang-chu');

Route::get('/nhan-vien', fn () => view('auth.home'))
    ->middleware(['auth', 'vai_tro:NHAN_VIEN'])
    ->name('nhan-vien.dashboard');

Route::post('/dang-xuat', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('dang-xuat');
