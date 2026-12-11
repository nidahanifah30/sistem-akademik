<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PresensiSiswa;
use App\Models\TahunAjaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalGuru  = Guru::count();
        $totalKelas = Kelas::count();
        $totalMapel = MataPelajaran::count();

        $siswaTerbaru = Siswa::with('Kelas')
            ->latest()
            ->take(5)
            ->get();

        $guruTerbaru = Guru::latest()
            ->take(5)
            ->get();

        $jumlahHadir = PresensiSiswa::whereDate('tanggal', today())
            ->where('status_kehadiran', 'hadir')
            ->count();

        $jumlahIzin = PresensiSiswa::whereDate('tanggal', today())
            ->where('status_kehadiran', 'izin')
            ->count();

        $jumlahSakit = PresensiSiswa::whereDate('tanggal', today())
            ->where('status_kehadiran', 'sakit')
            ->count();

        $jumlahAlpa = PresensiSiswa::whereDate('tanggal', today())
            ->where('status_kehadiran', 'alpa')
            ->count();

        $tahunAjaranAktif = TahunAjaran::where('status_aktif', true)
            ->first();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalMapel',
            'siswaTerbaru',
            'guruTerbaru',
            'jumlahHadir',
            'jumlahIzin',
            'jumlahSakit',
            'jumlahAlpa',
            'tahunAjaranAktif'
        ));
    }
}
