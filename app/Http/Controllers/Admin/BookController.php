<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->kategori;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $books = Book::when($kategori, function ($query) use ($kategori) {
            return $query->where('kategori', $kategori);
        })
            ->when($startDate, function ($query) use ($startDate) {
                return $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                return $query->whereDate('created_at', '<=', $endDate);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $genres = Genre::latest()->limit(50)->get();

        return view('admin.books.index', compact(
            'books',
            'genres',
            'kategori',
            'startDate',
            'endDate'
        ));
    }
    public function create()
    {
        $genres = Genre::latest()->limit(50)->get();

        return view('admin.books.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'ringkasan' => 'nullable',
            'kategori' => 'required|string|max:255|exists:genres,nama',
            'stok' => 'nullable|integer|min:0',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('gambar')->store('books', 'public');
        $redirectRoute = $request->routeIs('petugas.books.store')
            ? 'petugas.books.index'
            : 'admin.books.index';

        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'ringkasan' => $request->ringkasan,
            'kategori' => $request->kategori,
            'stok' => $request->stok ?? 0,
            'gambar' => $path,
        ]);

        return redirect()->route($redirectRoute)
            ->with('success', 'Buku berhasil ditambahkan.');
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

        return view('admin.books.show', compact('book', 'reviews'));
    }

    public function edit(Book $book)
    {
        $genres = Genre::latest()->limit(50)->get();

        return view('admin.books.edit', compact('book', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'ringkasan' => 'nullable',
            'kategori' => 'nullable',
            'stok' => 'nullable|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books.show', $book->id)
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    public function print(Request $request)
    {
        $kategori = $request->kategori;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $books = Book::when($kategori, function ($query) use ($kategori) {
            return $query->where('kategori', $kategori);
        })
            ->when($startDate, function ($query) use ($startDate) {
                return $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                return $query->whereDate('created_at', '<=', $endDate);
            })
            ->latest()
            ->get();

        $judulAlamat = '';

        if ($kategori) {
            $judulAlamat .= '<br>GENRE: ' . strtoupper($kategori);
        }

        if ($startDate && $endDate) {
            $judulAlamat .= '<br>PERIODE: ' . $startDate . ' s/d ' . $endDate;
        }

        $pdf = Pdf::loadView('admin.books.print', compact(
            'books',
            'kategori',
            'startDate',
            'endDate',
            'judulAlamat'
        ));

        return $pdf->stream('laporan-data-buku.pdf');
    }
}
