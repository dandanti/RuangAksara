<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GenreController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:genres,nama',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('genres', 'public');
        }

        Genre::create([
            'nama' => $request->nama,
            'gambar' => $gambar,
        ]);

        return back()->with('success', 'Genre berhasil ditambahkan');
    }


public function destroy(Genre $genre)
{
    if ($genre->gambar) {
        Storage::disk('public')->delete($genre->gambar);
    }

    $genre->delete();

    return back()->with('success', 'Genre berhasil dihapus');
}
}
