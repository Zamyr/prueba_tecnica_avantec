<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderViewController;

Route::redirect('/', '/orders-list');
Route::get('/orders-list', [OrderViewController::class, 'index'])->name('orders.index');