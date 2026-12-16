<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\TagihanSpp;

class TagihanSppController extends Controller
{
    public function index()
    {
        // Mengambil data siswa
        // Sementara menggunakan ID 1 karena autentikasi belum dibuat
        $siswa = Siswa::findOrFail(1);
        // Mengambil tagihan SPP milik siswa
        $tagihan = TagihanSpp::with('pembayaran')
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->paginate(10);

        // Ringkasan tagihan
        $totalTagihan = TagihanSpp::where('siswa_id', $siswa->id)
            ->count();
        $totalLunas = TagihanSpp::where('siswa_id', $siswa->id)
            ->where('status', 'lunas')
            ->count();
        $totalBelumBayar = TagihanSpp::where('siswa_id', $siswa->id)
            ->where('status', 'belum_bayar')
            ->count();
        $totalTunggakan = TagihanSpp::where('siswa_id', $siswa->id)
            ->where('status', 'belum_bayar')
            ->sum('nominal');

        return view('student.tagihan-spp.index', compact(
            'siswa',
            'tagihan',
            'totalTagihan',
            'totalLunas',
            'totalBelumBayar',
            'totalTunggakan'
        ));
    }
}