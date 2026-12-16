<?php

namespace App\Http\Controllers\Student;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use RuntimeException;
use App\Models\PresensiSiswa;

class AttendanceController extends Controller
{
    public function index()
    {
        // Mengambil akun yang sedang login
        $user = Auth::user();
        // Mengambil data siswa berdasarkan akun
        $siswa = $user->siswa;
        if (!$siswa) {
            throw new RuntimeException(
                'Data siswa tidak ditemukan untuk akun ini.'
            );
        }
        // Mengambil riwayat presensi siswa
        $presensi = PresensiSiswa::with([
            'jadwal.mataPelajaran',
            'jadwal.guru'
        ])
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal')
            ->get();
        // Menghitung jumlah kehadiran berdasarkan status
        $jumlahHadir = $presensi->where('status_kehadiran', 'hadir')->count();
        $jumlahIzin = $presensi->where('status_kehadiran', 'izin')->count();
        $jumlahSakit = $presensi->where('status_kehadiran', 'sakit')->count();
        $jumlahAlpa = $presensi->where('status_kehadiran', 'alpa')->count();
        // Menghitung persentase kehadiran
        $totalPresensi = $presensi->count();
        $persentaseKehadiran = $totalPresensi > 0
            ? round(($jumlahHadir / $totalPresensi) * 100, 2)
            : 0;

        return view('student.attendance.index', compact(
            'siswa',
            'presensi',
            'jumlahHadir',
            'jumlahIzin',
            'jumlahSakit',
            'jumlahAlpa',
            'persentaseKehadiran'
        ));
    }
}