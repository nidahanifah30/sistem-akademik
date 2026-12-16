<?php

namespace App\Http\Controllers\Student;

use Illuminate\Routing\Controller;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class ScheduleController extends Controller
{
    public function index()
    {
        // Mengambil data siswa berdasarkan akun yang sedang login
        $user = Auth::user();
        $siswa = $user->siswa;
        if (!$siswa) {
            throw new RuntimeException('Data siswa tidak ditemukan untuk akun ini.');
        }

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