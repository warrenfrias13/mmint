<?php

use App\Http\Controllers\MinerController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('miners', [MinerController::class, 'index'])->name('miners.index');
    Route::get('miners/create', [MinerController::class, 'create'])->name('miners.create');
    Route::post('miners', [MinerController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('miners.store');
    Route::get('miners/{miner}/edit', [MinerController::class, 'edit'])->name('miners.edit');
    Route::put('miners/{miner}', [MinerController::class, 'update'])->name('miners.update');
    Route::delete('miners/{miner}', [MinerController::class, 'destroy'])->name('miners.destroy');
});

require __DIR__.'/settings.php';
