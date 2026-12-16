<?php

namespace App\Http\Controllers\Student;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Nilai;
use RuntimeException;

class AssessmentController extends Controller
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
        // Mengambil akun yang sedang login
        $user = Auth::user();
        // Mengambil data siswa berdasarkan akun
        $siswa = $user->siswa;
        if (!$siswa) {
            throw new RuntimeException(
                'Data siswa tidak ditemukan untuk akun ini.'
            );
        }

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