<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class BookUserController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::when($request->kategori, function ($query) use ($request) {
                return $query->where('kategori', $request->kategori);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('user.buku', compact('books'));
    }


public function show(Book $book)
{
    $book->loadCount('reviews');

    $reviews = Review::with('user')
        ->where('book_id', $book->id)
        ->orderByDesc('rating')
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('user.detail-buku', compact('book', 'reviews'));
}
}
