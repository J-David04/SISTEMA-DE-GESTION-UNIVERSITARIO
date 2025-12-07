<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\InscripcionController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Dashboard
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// CRUD Carreras
Route::resource('carreras', CarreraController::class);

// CRUD Estudiantes
Route::resource('estudiantes', EstudianteController::class);

// CRUD Docentes
Route::resource('docentes', DocenteController::class);

// CRUD Inscripciones
Route::resource('inscripciones', InscripcionController::class)->parameters([
    'inscripciones' => 'inscripcion'
]);
