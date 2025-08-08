<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // Show all books
    // App\Http\Controllers\BookController.php

public function index(Request $request)
{
    $query = Book::query();

    // Search by title or author
    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('author', 'like', '%' . $request->search . '%');
        });
    }

    // Filter by genre
    if ($request->filled('genre')) {
        $query->where('genre', $request->genre);
    }

    $books = $query->paginate(30)->withQueryString();
    $genres = Book::select('genre')->distinct()->orderBy('genre')->pluck('genre');

    return view('books.index', compact('books', 'genres'));
}


    // Show form to create book
    public function create()
    {
        return view('books.create');
    }

    // Store new book
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string',
            'author'    => 'required|string',
            'publisher' => 'required|string',
            'year'      => 'required|integer',
            'genre'     => 'required|string',
            'shelf_no'  => 'required|string',
            'status'    => 'required|string',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    // Edit book
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('books.edit', compact('book'));
    }

    // Update book
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'     => 'required|string',
            'author'    => 'required|string',
            'publisher' => 'required|string',
            'year'      => 'required|integer',
            'genre'     => 'required|string',
            'shelf_no'  => 'required|string',
            'status'    => 'required|string',
        ]);

        $book = Book::findOrFail($id);
        $book->update($request->all());

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    // Delete book
    public function destroy($id)
    {
        Book::destroy($id);
        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }
}
