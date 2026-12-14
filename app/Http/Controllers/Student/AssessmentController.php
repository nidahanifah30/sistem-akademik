<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Nilai;

class AssessmentController extends Controller
{
    public function index()
    {
        // Mengambil data siswa sementara
        $siswa = Siswa::findOrFail(1);
        // Mengambil nilai siswa yang sudah dipublikasikan
        $nilai = Nilai::with([
            'jadwal.mataPelajaran',
            'jadwal.guru',
            'jadwal.tahunAjaran'
        ])
            ->where('siswa_id', $siswa->id)
            ->where('status_publikasi', true)
            ->orderByDesc('updated_at')
            ->get();
        return view('student.assessment.index', compact(
            'siswa',
            'nilai'
        ));
    }

    public function report()
    {
        // Mengambil data siswa sementara
        $siswa = Siswa::findOrFail(1);
        // Mengambil nilai yang sudah dipublikasikan
        $nilai = Nilai::with([
            'jadwal.mataPelajaran',
            'jadwal.guru',
            'jadwal.tahunAjaran'
        ])
            ->where('siswa_id', $siswa->id)
            ->where('status_publikasi', true)
            ->get();
        // Menghitung ringkasan nilai
        $rataRata = round($nilai->avg('nilai_akhir') ?? 0, 2);
        $nilaiTertinggi = $nilai->max('nilai_akhir') ?? 0;
        $nilaiTerendah = $nilai->min('nilai_akhir') ?? 0;
        $totalMapel = $nilai->count();
        return view('student.assessment.report', compact(
            'siswa',
            'nilai',
            'rataRata',
            'nilaiTertinggi',
            'nilaiTerendah',
            'totalMapel'
        ));
    }
}