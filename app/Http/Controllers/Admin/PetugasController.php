<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role', 'petugas')
            ->latest()
            ->paginate(15);

        return view('admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('admin.petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

        $passwordAsli = Str::random(8);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($passwordAsli),
            'role' => 'petugas',
        ]);

        Mail::html("
<h2>Ruang Aksara</h2>

<p>Halo {$request->name},</p>

<p>Akun petugas kamu berhasil dibuat.</p>

<p>
<b>Email:</b> {$request->email}<br>
<b>Password:</b> {$passwordAsli}
</p>

<p>Silakan login ke website Ruang Aksara.</p>
", function ($message) use ($request) {
    $message->to($request->email)
            ->subject('Akun Petugas Ruang Aksara');
});

        return redirect()->route('admin.petugas.index');
    }

    public function edit($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);

        return view('admin.petugas.edit', compact('petugas'));
    }

    public function update(Request $request, $id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);

        $petugas->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->password) {
            $petugas->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.petugas.index');
    }

    public function destroy($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        $petugas->delete();

        return redirect()->route('admin.petugas.index');
    }
    public function print()
{
    $petugas = User::where('role', 'petugas')->get();

    $pdf = Pdf::loadView('admin.petugas.print', compact('petugas'))
        ->setPaper('A4', 'landscape');

    return $pdf->stream('laporan-petugas.pdf');
}
}
