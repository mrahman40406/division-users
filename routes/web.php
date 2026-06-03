<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\DivisionUserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('/divisions', [DivisionController::class, 'store'])->name('divisions.store');
    Route::get('/divisions/{division}', [DivisionController::class, 'show'])->name('divisions.show');
    Route::delete('/divisions/{division}', [DivisionController::class, 'destroy'])->name('divisions.destroy');
    Route::get('/users/create', [DivisionUserController::class, 'create'])->name('users.create');
    Route::post('/users', [DivisionUserController::class, 'store'])->name('users.store');
    Route::get('/users/{divisionUser}/edit', [DivisionUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{divisionUser}', [DivisionUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{divisionUser}', [DivisionUserController::class, 'destroy'])->name('users.destroy');
});
