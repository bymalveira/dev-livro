<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        // Eager Loading
        // Lazy Loading

        // Mais performance

        $books = Book::with('genre')->orderBy('name')->paginate(5);

        return view('books.index', [
            'books' => $books,
        ]);
    }

    public function create()
    {
        $genres = Genre::all();
        return view('books.create', [
            'genres' => $genres,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'author' => 'required',
            'genre_id' => 'required|exists:genres,id',
            'year_of_publication' => 'required',
            'description' => 'nullable',
            'cover' => 'image|nullable'
        ]);

        if($request->hasFile('cover') && $request->file('cover')->isValid()) {
            $validated['cover'] = $request->file('cover')->store();
        }
        
        Book::create($validated);
        return redirect()->route('books.index');
    }

    public function show(Book $book)
    {
        $book->loadMissing('genre');
        return view('books.show', [
            'book' => $book,
        ]);
    }
}
