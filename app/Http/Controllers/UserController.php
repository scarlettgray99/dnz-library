<?php

namespace App\Http\Controllers;

use App\Models\User; // This tells Laravel to use the 'users' table
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showMembers()
    {
        // Fetch all users, newest first
        $members = User::orderBy('created_at', 'desc')->get();

        // Pass data to Blade view
        return view('members', compact('members'));
    }
}
