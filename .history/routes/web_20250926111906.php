<?php

use App\Http\Controllers\CustomersController;
use Illuminate\Support\Facades\Route;


// =========================== About List ===========================

Route::get('/', [CustomersController::class, 'index'])->name('customers.list');
