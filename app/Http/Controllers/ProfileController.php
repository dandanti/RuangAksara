<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Loan;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $loans = Loan::with(['book', 'review'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.profile', compact('user', 'loans'));
    }
}
