<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $user = $request->user();

        if (! $user) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Silakan login ulang sebelum meminjam buku.');
        }

        Loan::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status' => 'pending',
        ]);

        return redirect()->route('profile')->with('success', 'Peminjaman menunggu konfirmasi.');
    }

    public function confirm(Loan $loan)
    {
        $loan->update([
            'status' => 'dipinjam',
        ]);

        return back()->with('success', 'Peminjaman berhasil dikonfirmasi.');
    }
    public function requestReturn(Request $request, Loan $loan)
    {
        $request->validate([
            'catatan' => 'required|min:5'
        ], [
            'catatan.required' => 'Alasan pengembalian wajib diisi.',
            'catatan.min' => 'Alasan minimal 5 karakter.'
        ]);

        if ((int) $loan->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $bukuRusak = $request->has('buku_rusak');

        if (! in_array($loan->status, ['disetujui', 'dipinjam'])) {
            return back()->with('error', 'Buku ini tidak bisa diajukan untuk pengembalian.');
        }

        $loan->update([
            'status' => 'menunggu_pengembalian',
            'return_status' => 'menunggu_pengembalian',
            'catatan_pengembalian' => $request->catatan,
            'buku_rusak' => $bukuRusak,
        ]);

        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim.');
    }
}
