<?php

use App\Http\Controllers\CustomersController;
use App\Http\Controllers\TemplatesController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// =========================== About List ===========================

Route::get('/customers', [CustomersController::class, 'index'])->name('customers.list');
Route::get('/customers/create', [CustomersController::class, 'ShowCreate'])->name('customers.showCreate');
Route::get('/customers/detail', [CustomersController::class, 'ShowDetail'])->name('customers.showDetail');


// =========================== About Template ===========================

Route::get('/template/list', [TemplatesController::class, 'index'])->name('template.list');
