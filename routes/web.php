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

Route::middleware('admin')->controller(\App\Http\Controllers\Admin\AdminPeticionesController::class)->group(function () {
    Route::get('admin', 'index')->name('admin.home');
    Route::get('admin/peticiones/index', 'index')->name('admin.peticiones.index');
    Route::get('admin/peticiones/{id}', 'show')->name('admin.peticiones.show');
    Route::get('admin/peticion/add', 'create')->name('admin.peticiones.create');
    Route::get('admin/peticiones/edit/{id}', 'edit')->name('admin.peticiones.edit');
    Route::post('admin/peticiones', 'store')->name('admin.peticiones.store');
    Route::delete('admin/peticiones/{id}', 'delete')->name('admin.peticiones.delete');
    Route::put('admin/peticiones/{id}', 'update')->name('admin.peticiones.update');
    Route::put('admin/peticiones/estado/{id}', 'cambiarEstado')->name('admin.peticiones.estado');
});

Route::middleware('admin')->controller(\App\Http\Controllers\Admin\AdminCategoriasController::class)->group(function () {
    Route::get('admin/categorias/index', 'index')->name('admin.categorias.index');
    Route::get('admin/categoria/add', 'create')->name('admin.categorias.create');
    Route::get('admin/categorias/edit/{id}', 'edit')->name('admin.categorias.edit');
    Route::post('admin/categorias', 'store')->name('admin.categorias.store');
    Route::delete('admin/categorias/{id}', 'delete')->name('admin.categorias.delete');
    Route::put('admin/categorias/{id}', 'update')->name('admin.categorias.update');
});

Route::middleware('admin')->controller(\App\Http\Controllers\Admin\AdminUsersController::class)->group(function () {
    Route::get('admin/users/index', 'index')->name('admin.users.index');
    Route::get('admin/user/add', 'create')->name('admin.users.create');
    Route::get('admin/users/edit/{id}', 'edit')->name('admin.users.edit');
    Route::post('admin/users', 'store')->name('admin.users.store');
    Route::delete('admin/users/{id}', 'delete')->name('admin.users.delete');
    Route::put('admin/users/{id}', 'update')->name('admin.users.update');
});
Route::resource('peticiones', PeticioneController::class);

require __DIR__.'/auth.php';
