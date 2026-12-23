<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\SolicitudCambioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/principal', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('principal');

Route::middleware('auth')->group(function () {

    Route::resource('proyectos', ProyectoController::class)
        ->parameters(['proyectos' => 'proyecto']);

    Route::resource('solicitudes-cambio', SolicitudCambioController::class)
        ->parameters(['solicitudes-cambio' => 'solicitudCambio']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
