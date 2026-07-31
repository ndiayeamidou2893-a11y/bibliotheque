<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;

Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);
Route::resource('loans', LoanController::class);

// Route métier personnalisée pour les emprunts
Route::patch('/loans/{loan}/return', [LoanController::class, 'markAsReturned'])->name('loans.return');

Route::get('/', function () {
    return view('welcome');
});
