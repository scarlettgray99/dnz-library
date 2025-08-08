<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = DB::table('books')->count();
        $availableBooks = DB::table('books')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['available'])
            ->count();
        $checkedOut = DB::table('books')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['borrowed'])
            ->count();
        $totalMembers = DB::table('users')->count();

        // Get book count per genre/section
        $genres = DB::table('books')
            ->select('genre', DB::raw('count(*) as count'))
            ->groupBy('genre')
            ->orderBy('genre')
            ->get();

        return view('dashboard', compact(
            'totalBooks',
            'availableBooks',
            'checkedOut',
            'totalMembers',
            'genres'
        ));
    }
}
