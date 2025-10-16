<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        // Ambil semua data author
        $authors = Author::all();

        // Kirim ke view authors.index
        return view('authors.index', compact('authors'));
    }
}
