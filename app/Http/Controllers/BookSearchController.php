<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookSearchController extends Controller
{
    public function index(Request $request)
{
    $query = DB::table('books');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%$search%")
              ->orWhere('author', 'like', "%$search%")
              ->orWhere('isbn', 'like', "%$search%");
        });
    }

    if ($request->filled('genre') && $request->genre !== 'all') {
        $query->where('genre', $request->genre);
    }

    if ($request->filled('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    if ($request->filled('sort')) {
        $query->orderBy($request->sort, 'asc');
    }

    // ✅ Use paginate() instead of get()
    $books = $query->paginate(30)->withQueryString();

    $genres = DB::table('books')->select('genre')->distinct()->pluck('genre');

    return view('books.search', compact('books', 'genres'));
}

}
