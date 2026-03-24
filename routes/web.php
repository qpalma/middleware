<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\CarController;

Route::get('/', function () {
    return redirect('/owners');
});

Auth::routes([
    'reset' => false,
    'verify' => false,
    'confirm' => false,
]);

Route::resource('owners', OwnerController::class)->only(['index']);

Route::middleware(['auth'])->group(function () {
    Route::resource('cars', CarController::class)->only(['index']);
});

Route::middleware(['auth', 'role:moderator,admin'])->group(function () {
    Route::resource('owners', OwnerController::class)->only(['create', 'store', 'edit', 'update']);
    Route::resource('cars', CarController::class)->only(['create', 'store', 'edit', 'update']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/owners/{owner}', [OwnerController::class, 'destroy'])->name('owners.destroy');
    Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
});
