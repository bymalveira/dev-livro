<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{

    // Index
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


    // Create / Store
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
        return redirect()->route('books.index')->with('success', 'Livro adicionado com sucesso!');
    }

    // Show
    public function show(Book $book)
    {
        $book->loadMissing('genre');
        return view('books.show', [
            'book' => $book,
        ]);
    }

    // Update / Edit
    public function update(Book $book, Request $request)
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
            if ($book->cover) {
                Storage::delete($book->cover);
            }
            $validated['cover'] = $request->file('cover')->store();
        }
        
        $book->update($validated);
        return redirect()->route('books.index')->with('success', 'Livro editado com sucesso!');
    }

    public function edit(Book $book)
    {
        $genres = Genre::all();
        return view('books.edit', [
            'book' => $book,
            'genres' => $genres
        ]);
    }

    // Destroy
    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::delete($book->cover);
        }
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Livro excluido com sucesso!');
    }
}
