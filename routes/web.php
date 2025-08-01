<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BillController;

// Show all bills
Route::get('/', [BillController::class, 'index'])->name('bills.index');

// Show the form to create a new bill
Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');

// Store a new bill
Route::post('/bills', [BillController::class, 'store'])->name('bills.store');

// Show a specific bill with all details and calculation
Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');

// Add a new friend to a bill
Route::post('/bills/{bill}/friends', [BillController::class, 'addFriend'])->name('bills.addFriend');

// Add a new expense to a bill
Route::post('/bills/{bill}/expenses', [BillController::class, 'addExpense'])->name('bills.addExpense');
