<?php

use App\Http\Controllers\AsignaturaController;
use Illuminate\Support\Facades\Route;

Route::get('/',[AsignaturaController::class,'lista'])->name('lista');
Route::get('crear',[AsignaturaController::class,'crearForm'])->name('crear.form');
Route::post('crear',[AsignaturaController::class,'crear'])->name('crear');
