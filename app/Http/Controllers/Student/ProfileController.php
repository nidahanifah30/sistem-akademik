<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;

class ProfileController extends Controller
{
    public function index()
    {
        // Mengambil data siswa sementara
        $siswa = Siswa::with([
            'user',
            'kelas.waliKelas'
        ])->findOrFail(1);
        return view('student.profile.index', compact('siswa'));
    }
}