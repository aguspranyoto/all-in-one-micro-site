<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'not_suspended', 'role:admin', 'litespeed.nocache'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::patch('/pages/{page}/suspend', [AdminPageController::class, 'toggleSuspend'])->name('pages.toggle-suspend');

        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    });
