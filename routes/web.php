<?php

use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $books = Book::all();

    return view('index', [
        'books' => $books,
    ]);
})->name('home.index');
