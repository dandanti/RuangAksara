<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role', 'user')
            ->when($request->alamat, fn($q) => $q->where('alamat', $request->alamat))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->is('petugas/*')) {
            return view('petugas.users.index', compact('users'));
        }

        return view('admin.users.index', compact('users'));
    }

    public function print(Request $request)
    {
        $users = User::where('role', 'user')
            ->when($request->alamat, fn($q) => $q->where('alamat', $request->alamat))
            ->latest()
            ->get();

        $judulAlamat = $request->alamat ? ' WILAYAH ' . strtoupper($request->alamat) : '';

        $pdf = Pdf::loadView('admin.users.print', compact('users', 'judulAlamat'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-data-user.pdf');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'user') {
            return back()->with('error', 'Hanya akun user yang boleh dihapus.');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}
