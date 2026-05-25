<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class UserController extends Controller
{
    public function index()
    {
        $genres = Genre::latest()->limit(8)->get();

        return view('user.index', compact('genres'));
    }
}
