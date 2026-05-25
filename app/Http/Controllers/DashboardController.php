<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;

class DashboardController extends Controller
{
    public function index()
    {
        return $this->admin();
    }

    public function admin()
    {
        $books = Book::latest()->limit(6)->get();
        $genres = Genre::latest()->limit(8)->get();

        return view('admin.dashboard', compact('books', 'genres'));
    }

    public function petugas()
    {
        $books = Book::latest()->limit(4)->get();
        $genres = Genre::latest()->limit(8)->get();

        return view('petugas.dashboard', compact('books', 'genres'));
    }
}
