<?php

use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home.index');


Route::get('/livros', function () {
    $books = Book::all();

    return view('books.show', [
        'books' => $books,
    ]);
})->name('books.show');
