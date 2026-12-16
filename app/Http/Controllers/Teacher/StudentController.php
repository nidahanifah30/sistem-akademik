<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Siswa;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
        // Mengambil data guru yang sedang login
        $guru = Auth::user()->guru;
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan.');
        }
        // Mengambil siswa dari kelas yang diajar atau menjadi wali kelas
        $siswa = Siswa::with('kelas')
            ->whereHas('kelas', function ($query) use ($guru) {
                $query->where(function ($q) use ($guru) {
                    // Kelas yang diajar berdasarkan jadwal
                    $q->whereHas('jadwal', function ($jadwal) use ($guru) {
                        $jadwal->where('guru_id', $guru->id);
                    })
                    // Kelas yang menjadi tanggung jawab sebagai wali kelas
                    ->orWhere('wali_kelas_id', $guru->id);
                });
            })
            ->orderBy('nama')
            ->get();
        return view('teacher.student.index', compact('siswa'));
    }
}
