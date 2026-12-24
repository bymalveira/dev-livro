<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        // Eager Loading
        // Lazy Loading

        // Mais performance

        $books = Book::with('genre')->paginate(5);

        return view('books.index', [
            'books' => $books,
        ]);
    }

    public function show(Book $book)
    {
        $book->loadMissing('genre');
        return view('books.show', [
            'book' => $book,
        ]);
    }
}
