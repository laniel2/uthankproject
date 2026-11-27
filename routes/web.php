<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans')->name('home');

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);
Route::resource('loans', LoanController::class)->only(['index']);
