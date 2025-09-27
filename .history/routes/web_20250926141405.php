<?php

use App\Http\Controllers\CustomersController;
use App\Http\Controllers\TemplatesController;
use Illuminate\Support\Facades\Route;


// =========================== About List ===========================

Route::get('/', [CustomersController::class, 'index'])->name('customers.list');
Route::get('/customers/create', [CustomersController::class, 'ShowCreate'])->name('customers.showCreate');
Route::get('/customers/detail', [CustomersController::class, 'ShowDetail'])->name('customers.showDetail');




// =========================== About Template ===========================

Route::get('/template/list', [TemplatesController::class, 'index'])->name('template.list');
Route::get('/template/create', [TemplatesController::class, 'ShowCreate'])->name('template.showCreate');
Route::get('/template/detail', [TemplatesController::class, 'ShowDetail'])->name('template.showDetail');
