<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('student.dashboard', [
            'namaKelas' => '-',
            'rataRataNilai' => 0,
            'persentaseKehadiran' => 0,
            'totalMapel' => 0,
            'jadwalHariIni' => collect(),
            'nilaiTerbaru' => collect(),
            'jumlahHadir' => 0,
            'jumlahIzin' => 0,
            'jumlahSakit' => 0,
            'jumlahAlpa' => 0,
            'tahunAjaranAktif' => null,
        ]);
    }
}