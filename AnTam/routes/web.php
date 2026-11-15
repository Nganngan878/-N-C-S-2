<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChuyenKhoaController;
use App\Http\Controllers\DatLichController;
use App\Http\Controllers\LichHenController;
use App\Http\Controllers\Staff\LoginController as StaffLoginController;
use App\Http\Controllers\TimBacSiController;
use Illuminate\Support\Facades\Route;

Route::get('/chuyen-khoa', [ChuyenKhoaController::class, 'index'])
    ->name('chuyen-khoa.index');
Route::get('/bac-si', [TimBacSiController::class, 'index'])
    ->name('bac-si.index');
Route::get('/bac-si/{bacSi}', [TimBacSiController::class, 'show'])
    ->whereNumber('bacSi')
    ->name('bac-si.show');

Route::middleware(['auth', 'vai_tro:BENH_NHAN'])->group(function () {
    Route::get('/lich-cua-toi', [LichHenController::class, 'index'])
        ->name('lich-hen.index');
    Route::get('/lich-hen/{lichHen}', [LichHenController::class, 'show'])
        ->whereNumber('lichHen')
        ->name('lich-hen.show');
    Route::post('/lich-hen/{lichHen}/huy', [LichHenController::class, 'huy'])
        ->whereNumber('lichHen')
        ->name('lich-hen.huy');

    Route::get('/dat-lich/{bacSi}', [DatLichController::class, 'create'])
        ->whereNumber('bacSi')
        ->name('dat-lich.create');
    Route::post('/dat-lich/{bacSi}', [DatLichController::class, 'store'])
        ->whereNumber('bacSi')
        ->name('dat-lich.store');
    Route::get('/dat-lich/hoan-tat/{lichHen}', [DatLichController::class, 'success'])
        ->whereNumber('lichHen')
        ->name('dat-lich.success');
});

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

Route::get('/', fn () => view('auth.home'))->name('trang-chu');

Route::get('/nhan-vien', fn () => view('auth.home'))
    ->middleware(['auth', 'vai_tro:NHAN_VIEN'])
    ->name('nhan-vien.dashboard');

Route::post('/dang-xuat', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('dang-xuat');
