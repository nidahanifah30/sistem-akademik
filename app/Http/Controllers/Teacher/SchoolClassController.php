<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        // Mengambil daftar kelas beserta tahun ajaran dan jumlah siswa
        $kelas = Kelas::with(['tahunAjaran', 'waliKelas'])
            ->withCount('siswa')
            ->get();
        return view('teacher.school-class.index', compact('kelas'));
    }

    public function show($id)
    {
        // Mengambil detail kelas beserta data terkait
        $kelas = Kelas::with([
            'siswa',
            'waliKelas',
            'tahunAjaran'
        ])->findOrFail($id);

        return view('teacher.school-class.show', compact('kelas'));
    }
}