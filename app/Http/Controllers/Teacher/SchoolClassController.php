<?php

namespace App\Http\Controllers\Teacher;

use Illuminate\Routing\Controller;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class SchoolClassController extends Controller
{
    public function index()
    {
        // Mengambil data guru yang sedang login
        $guru = Auth::user()->guru;
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan.');
        }
        // Mengambil kelas yang diajar atau menjadi wali kelas
        $kelas = Kelas::with(['tahunAjaran', 'waliKelas'])
            ->withCount('siswa')
            ->where(function ($query) use ($guru) {
                // Kelas yang diajar berdasarkan jadwal
                $query->whereHas('jadwal', function ($q) use ($guru) {
                    $q->where('guru_id', $guru->id);
                })
                // Kelas yang menjadi tanggung jawab sebagai wali kelas
                ->orWhere('wali_kelas_id', $guru->id);
            })
            ->orderBy('nama_kelas')
            ->get();
        return view('teacher.school-class.index', compact('kelas'));
    }

    public function show($id)
    {
        // Mengambil data guru yang sedang login
        $guru = Auth::user()->guru;
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan.');
        }
        // Mengambil detail kelas yang memang menjadi tanggung jawab guru
        $kelas = Kelas::with([
            'siswa',
            'waliKelas',
            'tahunAjaran'
        ])
            ->where(function ($query) use ($guru) {
                $query->whereHas('jadwal', function ($q) use ($guru) {
                    $q->where('guru_id', $guru->id);
                })
                ->orWhere('wali_kelas_id', $guru->id);
            })
            ->findOrFail($id);
        return view('teacher.school-class.show', compact('kelas'));
    }
}
