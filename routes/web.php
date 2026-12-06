<?php

use App\Http\Controllers\LoanController;
use App\Http\Controllers\DebtorController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans');

Route::get('debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::get('debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');

Route::get('loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
