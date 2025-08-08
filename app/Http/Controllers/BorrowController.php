<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowController extends Controller
{
    public function index()
    {
        // Get all users
        $users = DB::table('users')->get();

        // Only show books where status is available (case-insensitive, trimmed)
        $books = DB::table('books')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['available'])
            ->get();

        // Get active borrow records with user and book info
        $checkouts = DB::table('borrows')
            ->join('users', 'borrows.user_id', '=', 'users.id')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select('borrows.*', 'users.name as user_name', 'books.title as book_title')
            ->whereNull('return_date')
            ->get();

        // Filter out overdue books
        $overdues = $checkouts->filter(function ($c) {
            return Carbon::parse($c->due_date)->isPast();
        });

        return view('borrows.index', compact('users', 'books', 'checkouts', 'overdues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        // Use transaction to ensure atomic operation
        DB::transaction(function () use ($request) {
            $book = DB::table('books')->lockForUpdate()->where('id', $request->book_id)->first();

            // Safely compare status (trimmed, lowercase)
            if (!$book || strtolower(trim($book->status)) !== 'available') {
                throw new \Exception('Book is not available.');
            }

            // Insert borrow record
            DB::table('borrows')->insert([
                'user_id' => $request->user_id,
                'book_id' => $request->book_id,
                'borrow_date' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
            ]);

            // Update book status to borrowed
            DB::table('books')->where('id', $request->book_id)->update([
                'status' => 'borrowed',
            ]);
        });

        return back()->with('success', 'Book successfully borrowed.');
    }

    public function return($id)
    {
        $borrow = DB::table('borrows')->where('id', $id)->first();

        if (!$borrow || $borrow->return_date) {
            return back()->with('error', 'Invalid return.');
        }

        // Use transaction to ensure both return and book status update
        DB::transaction(function () use ($borrow) {
            // Update return date
            DB::table('borrows')->where('id', $borrow->id)->update([
                'return_date' => now()->toDateString(),
            ]);

            // Set book back to available
            DB::table('books')->where('id', $borrow->book_id)->update([
                'status' => 'available',
            ]);
        });

        return back()->with('success', 'Book returned successfully.');
    }
}
