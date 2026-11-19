<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoucherController;

// Menampilkan halaman voucher
Route::get('/', [VoucherController::class, 'index']);

// Menambahkan voucher
Route::post('/voucher', [VoucherController::class, 'store']);

// Menampilkan halaman edit voucher
Route::get('/voucher/{id}/edit', [VoucherController::class, 'edit']);

// Menyimpan perubahan voucher
Route::put('/voucher/{id}', [VoucherController::class, 'update']);

// Menghapus voucher
Route::delete('/voucher/{id}', [VoucherController::class, 'destroy']);