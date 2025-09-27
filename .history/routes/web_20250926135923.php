<?php

use App\Http\Controllers\CustomersController;
use Illuminate\Support\Facades\Route;


// =========================== About List ===========================

Route::get('/', [CustomersController::class, 'index'])->name('customers.list');
Route::get('/customers/create', [CustomersController::class, 'ShowCreate'])->name('customers.showCreate');
Route::get('/customers1/detail', [CustomersController::class, 'ShowDetail'])->name('customers.showDetail');
