<?php

namespace App\Http\Controllers\Student;

use Illuminate\Routing\Controller;
use App\Models\TagihanSpp;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class TagihanSppController extends Controller
{
    public function index()
    {
        // Mengambil data siswa berdasarkan akun yang sedang login
        $user = Auth::user();
        $siswa = $user->siswa;
        if (!$siswa) {
            throw new RuntimeException('Data siswa tidak ditemukan untuk akun ini.');
        }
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