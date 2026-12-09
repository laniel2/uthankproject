<?php

use App\Http\Controllers\DailyCollectionController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans')->name('home');

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');
Route::redirect('/debtors', '/debtor');
Route::get('/debtors/{debtor}', [DebtorController::class, 'show'])->name('debtors.legacy-show');
Route::resource('loans', LoanController::class)->only(['index']);
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
Route::get('/daily-collection', [DailyCollectionController::class, 'index'])->name('daily-collection.index');
