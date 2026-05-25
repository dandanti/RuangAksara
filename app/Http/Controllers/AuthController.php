<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Genre;
use App\Models\Book;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function registerPost(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'min:8',
                'max:8',
                'regex:/[0-9]/'
            ],
            'alamat' => 'required',
        ], [
            'password.min' => 'Password harus 8 karakter',
            'password.max' => 'Password maksimal 8 karakter',
            'password.regex' => 'Password harus mengandung angka',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'alamat' => $validated['alamat'],
            'role' => 'user',
        ]);

        return redirect()->route('login');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function logoutPage()
    {
        return view('auth.logout');
    }

    public function loginPost(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role == 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->route('user');
    }

    return back()
        ->withInput()
        ->withErrors([
            'email' => 'Email atau password salah.',
        ]);
}
    public function userPage()
    {
        $genres = Genre::latest()->limit(8)->get();
        $books = Book::latest()->limit(6)->get();

        return view('user.index', compact('genres', 'books'));
    }

    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak ditemukan.',
        ]);

        return redirect()->route('reset.password', ['email' => $request->email]);
    }

    public function resetPassword($email)
    {
        return view('auth.reset-password', compact('email'));
    }

    public function updatePassword(Request $request, $email)
    {
        $request->validate([
            'password' => [
                'required',
                'min:8',
                'max:8',
                'regex:/[0-9]/',
                'confirmed'
            ],
        ], [
            'password.min' => 'Password harus 8 karakter.',
            'password.max' => 'Password maksimal 8 karakter.',
            'password.regex' => 'Password harus mengandung angka.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::where('email', $email)->firstOrFail();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Password berhasil diganti.');
    }
        public function adminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLoginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = User::where('email', $request->email)
            ->where('role', 'admin')
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Email atau password admin salah.',
                ]);
        }

        Auth::login($admin);

        return redirect()->route('admin.dashboard');
    }

}
