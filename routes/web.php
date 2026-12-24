<?php

use App\Http\Controllers\HomeController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home.index');


Route::get('/livros', function () {
    $books = Book::all();

    return view('books.index', [
        'books' => $books,
    ]);
})->name('books.index');

Route::get('/livros/{id}', function ($id) {
    $book = Book::findOrFail($id);

    return view('books.show', [
        'book' => $book,
    ]);
})->name('books.show');
