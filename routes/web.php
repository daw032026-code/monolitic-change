<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\PeticioneController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoyagerUsersController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PagesController::class, 'home'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('mispeticiones', [PeticioneController::class, 'listMine'])->name('peticiones.mine');
    Route::post('peticiones/firmar/{id}', [PeticioneController::class, 'firmar'])->name('peticiones.firmar');
    Route::get('peticionesfirmadas', [VoyagerUsersController::class, 'peticionesFirmadas'])->name('peticiones.peticionesfirmadas');
});

Route::resource('peticiones', PeticioneController::class);

require __DIR__.'/auth.php';
