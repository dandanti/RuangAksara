<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create(Loan $loan)
    {
        $loan->load(['book', 'review']);

        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($loan->status !== 'dikembalikan') {
            return back()->with('error', 'Buku belum dikembalikan.');
        }

        if ($loan->review) {
            return back()->with('error', 'Buku sudah diulas.');
        }

        return view('user.reviews.create', compact('loan'));
    }

    public function store(Request $request, Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'kondisi_buku' => 'required',
            'ulasan' => 'required|min:5',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'book_id' => $loan->book_id,
            'loan_id' => $loan->id,
            'rating' => $request->rating,
            'kondisi_buku' => $request->kondisi_buku,
            'ulasan' => $request->ulasan,
        ]);

        return redirect()->route('profile')
            ->with('success', 'Ulasan berhasil dikirim.');
    }
}
