<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('/products', ProductController::class);

Route::resource('/posts', PostController::class);



Route::redirect('/','/transactions');
Route::resource('transactions', TransactionController::class);





