<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        // Mengambil data guru berdasarkan akun yang sedang login
        $guru = Guru::with('user')
            ->where('user_id', Auth::id())
            ->firstOrFail();
        return view('teacher.profile.index', compact('guru'));
    }
}