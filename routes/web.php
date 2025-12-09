<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

// Routes pour les Livres (CRUD Complet)
Route::resource('books', BookController::class);

// Routes pour les Étudiants
Route::resource('students', StudentController::class);

// Routes pour les Emprunts
Route::resource('loans', LoanController::class)->only(['index', 'create', 'store']);
Route::post('loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
