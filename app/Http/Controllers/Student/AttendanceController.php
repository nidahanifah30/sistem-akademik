<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\PresensiSiswa;

class AttendanceController extends Controller
{
    public function index()
    {
        // Mengambil data siswa sementara
        $siswa = Siswa::findOrFail(1);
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