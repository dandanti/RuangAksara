<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminAccountCreated;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')
            ->latest()
            ->paginate(15);

        return view('admin.admin.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $emailSudahAda = User::where('email', $request->email)->first();

        if ($emailSudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Email ini masih terdaftar di data user. Pakai email lain atau hapus akun tersebut dari data user.',
                ]);
        }

        $plainPassword = Str::random(10);

        $admin = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => 'admin',
        ]);

        try {
            Mail::to($admin->email)->send(new AdminAccountCreated($admin, $plainPassword));
        } catch (\Throwable $e) {
            Log::error('Gagal kirim email admin: ' . $e->getMessage());

            return redirect()
                ->route('admin.data.index')
                ->with('warning', 'Admin berhasil ditambahkan, tapi email gagal dikirim.');
        }

        return redirect()
            ->route('admin.data.index')
            ->with('success', 'Admin berhasil ditambahkan dan password sudah dikirim ke email.');
    }

    public function edit($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        return view('admin.admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $emailSudahAda = User::where('email', $request->email)
            ->where('id', '!=', $admin->id)
            ->first();

        if ($emailSudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Email ini sudah dipakai akun lain.',
                ]);
        }

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()
            ->route('admin.data.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        $admin->delete();

        return redirect()
            ->route('admin.data.index')
            ->with('success', 'Data admin berhasil dihapus.');
    }
}
