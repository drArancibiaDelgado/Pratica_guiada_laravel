<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\InscripcionController;


Route::get('/', function () {
    
    return view('welcome');
});
Route::middleware(['auth'])->group(function () { 
Route::resource('cursos', CursoController::class); 
Route::resource('personas', PersonaController::class);  
Route::resource('inscripciones', InscripcionController::class); }); 

