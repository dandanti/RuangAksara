<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Book $book)
    {
        $wishlist = session()->get('wishlist', []);

        if (in_array($book->id, $wishlist)) {

            $wishlist = array_diff($wishlist, [$book->id]);

        } else {

            $wishlist[] = $book->id;
        }

        session()->put('wishlist', $wishlist);

        return back();
    }

    public function index()
    {
        $wishlist = session()->get('wishlist', []);

        $books = Book::whereIn('id', $wishlist)->get();

        return view('user.wishlist', compact('books'));
    }
}