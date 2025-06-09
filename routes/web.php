<?php

use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/usuarios', function () {
    return view('usuarios');
})->middleware(['auth', 'verified'])->name('usuarios');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Rutas para administradores
Route::middleware(['auth', 'role:admin'])->prefix('/admin')->group(function () {
    Route::get('/health', function () {
        return 'Ruta de salud del admin';
    })->name('admin.health');

    Route::resource('estudiantes',EstudianteController::class);
});

// Rutas para directores
Route::middleware(['auth', 'role:director'])->prefix('/director')->group(function () {
    Route::get('/health', function () {
        return 'Ruta de salud del director';
    })->name('director.health');
});

// Rutas para docentes
Route::middleware(['auth', 'role:docente'])->prefix('/docente')->group(function () {
    Route::get('/health', function () {
        return 'Ruta de salud del docente';
    })->name('docente.health');
});