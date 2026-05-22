<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArisanController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Arisan CRUD and member management
    Route::resource('arisan', ArisanController::class);
    Route::post('arisan/{arisan}/peserta', [ArisanController::class, 'addPeserta'])->name('arisan.peserta.add');
    Route::delete('arisan/{arisan}/peserta/{peserta}', [ArisanController::class, 'removePeserta'])->name('arisan.peserta.remove');

    // Peserta CRUD
    Route::resource('peserta', PesertaController::class)->parameters([
        'peserta' => 'peserta'
    ]);

    // Pembayaran CRUD
    Route::resource('pembayaran', PembayaranController::class)->only(['index', 'create', 'store', 'destroy']);
});

require __DIR__.'/auth.php';
