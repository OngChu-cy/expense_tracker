<?php

use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TransactionController::class, 'dashboard'])->name('dashboard');
    
    // Transactions (full resource routes)
    Route::resource('transactions', TransactionController::class)->except(['show']);
    
    // Custom transaction routes
    Route::get('/create-transaction', [TransactionController::class, 'create'])->name('Create Transaction');
    Route::get('/export-pdf', [TransactionController::class, 'exportPdf'])->name('transactions.exportPdf');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';