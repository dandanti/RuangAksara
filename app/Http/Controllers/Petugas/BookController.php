<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $genres = Genre::latest()->limit(50)->get();

        $books = Book::query()
            ->when($request->kategori, fn($q) => $q->where('kategori', $request->kategori))
            ->when($request->start_date, fn($q) => $q->whereDate('created_at', '>=', $request->start_date))
            ->when($request->end_date, fn($q) => $q->whereDate('created_at', '<=', $request->end_date))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('petugas.books.index', compact('books', 'genres'));
    }

    public function create()
    {
        $genres = Genre::latest()->limit(50)->get();

        return view('petugas.books.create', compact('genres'));
    }

    public function show(Book $book)
    {
        $book->loadCount('reviews')->loadAvg('reviews', 'rating');

        $reviews = $book->reviews()
            ->with('user')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.books.show', compact('book', 'reviews'));
    }

    public function edit(Book $book)
    {
        $genres = Genre::latest()->limit(50)->get();

        return view('petugas.books.edit', compact('book', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'kategori' => 'required|string|max:255|exists:genres,nama',
            'stok' => 'nullable|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('books', 'public');
        }

        $data['stok'] = $data['stok'] ?? 0;

        $book->update($data);

        return redirect()->route('petugas.books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }
}
