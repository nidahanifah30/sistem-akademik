<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Jadwal;

class ScheduleController extends Controller
{
    public function index()
    {
        // Mengambil data siswa sementara
        $siswa = Siswa::findOrFail(1);
        // Mengambil jadwal berdasarkan kelas siswa
        $jadwal = Jadwal::with([
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ])
            ->where('kelas_id', $siswa->kelas_id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();
        return view('student.schedule.index', compact(
            'siswa',
            'jadwal'
        ));
    }
}