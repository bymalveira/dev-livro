<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home.index');

/////////

// Books
Route::get('/livros', [BookController::class, 'index'])->name('books.index');

// Create / Store
Route::get('/livros/criar', [BookController::class, 'create'])->name('books.create');
Route::post('/livros/criar', [BookController::class, 'store'])->name('books.store');

// Edit / Update
Route::get('/livros/{book}/editar', [BookController::class, 'edit'])->name('books.edit');
Route::put('/livros/{book}', [BookController::class, 'update'])->name('books.update');

// Show
Route::get('/livros/{book}', [BookController::class, 'show'])->name('books.show');

// Destroy
Route::delete('/livros/{book}', [BookController::class, 'destroy'])->name('books.destroy');
