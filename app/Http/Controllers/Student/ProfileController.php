<?php

namespace App\Http\Controllers\Student;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;
        if (!$siswa) {
            throw new RuntimeException(
                'Data siswa tidak ditemukan untuk akun ini.'
            );
        }
        $siswa->load([
            'user',
            'kelas.waliKelas'
        ]);
        return view('student.profile.index', compact('siswa'));
    }
}