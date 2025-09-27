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
Route::post('/customers/store', [CustomersController::class, 'store'])->name('customers.store');
Route::get('/customers/limit', [CustomersController::class, 'getLimit'])->name('customers.limit');
Route::get('/customers/edit/{id}', [CustomersController::class, 'ShowEdit'])->name('customers.showEdit');
Route::post('/customers/update/{id}', [CustomersController::class, 'update'])->name('customers.update');
Route::get('/customers/delete/{id}', [CustomersController::class, 'delete'])->name('customers.delete');



Route::get('/customers/detail', [CustomersController::class, 'ShowDetail'])->name('customers.showDetail');

// =========================== About Template ===========================

Route::get('/template/list', [TemplatesController::class, 'index'])->name('template.list');
