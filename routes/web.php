<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/syarat-ketentuan', [HomeController::class, 'terms'])->name('terms');
Route::get('/kebijakan-privasi', [HomeController::class, 'privacy'])->name('privacy');

Route::post('/daftar-minat', [LeadController::class, 'store'])->middleware('throttle:10,1')->name('leads.store');

Route::post('/beli', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('order.store');
Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('order.show');
Route::get('/unduh/{token}', [OrderController::class, 'download'])->middleware('throttle:20,1')->name('order.download');

Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');
Route::get('/midtrans/selesai', [MidtransController::class, 'finish'])->name('midtrans.finish');

// Admin
Route::middleware('guest')->group(function () {
    Route::get('/admin/masuk', [AuthController::class, 'show'])->name('login');
    Route::post('/admin/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/minat', [AdminController::class, 'leads'])->name('leads');
    Route::get('/minat.csv', [AdminController::class, 'leadsCsv'])->name('leads.csv');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::post('/pesanan/{order}/kirim-ulang', [AdminController::class, 'resendEmail'])->name('orders.resend');
    Route::get('/ebook', [AdminController::class, 'ebook'])->name('ebook');
    Route::post('/ebook', [AdminController::class, 'uploadEbook'])->name('ebook.upload');
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});
