<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;

class LandingController extends Controller
{
    public function index()
    {
        $books = Book::latest()->limit(3)->get();
        $genres = Genre::latest()->limit(8)->get();

        return view('landing', compact('books', 'genres'));
    }
}
