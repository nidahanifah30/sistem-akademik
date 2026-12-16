<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('teacher.dashboard', [
            'totalKelasDiajar' => 0,
            'totalSiswa' => 0,
            'totalMapel' => 0,
            'totalJadwal' => 0,
            'jadwalHariIni' => collect(),
            'kelasDiajar' => collect(),
            'jumlahHadir' => 0,
            'jumlahIzin' => 0,
            'jumlahSakit' => 0,
            'jumlahAlpa' => 0,
            'tahunAjaranAktif' => null,
        ]);
    }
}