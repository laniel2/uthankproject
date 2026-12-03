<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans')->name('home');

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::redirect('/debtors', '/debtor');
Route::resource('debtors', DebtorController::class)->only(['show']);
Route::resource('loans', LoanController::class)->only(['index']);
