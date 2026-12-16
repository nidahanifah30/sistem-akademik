<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\PembayaranSpp;

class PembayaranSppController extends Controller
{
    public function index()
    {
        // Sementara menggunakan ID 1 karena autentikasi belum dibuat
        $siswa = Siswa::findOrFail(1);
        // Mengambil transaksi pembayaran milik siswa yang sedang ditampilkan
        $pembayaran = PembayaranSpp::with('tagihanSpp')
            ->whereHas('tagihanSpp', function ($query) use ($siswa) {
                $query->where('siswa_id', $siswa->id);
            })
            ->latest()
            ->paginate(10);
        // Ringkasan transaksi
        $totalTransaksi = PembayaranSpp::whereHas('tagihanSpp', function ($query) use ($siswa) {
            $query->where('siswa_id', $siswa->id);
        })->count();
        $totalBerhasil = PembayaranSpp::whereHas('tagihanSpp', function ($query) use ($siswa) {
            $query->where('siswa_id', $siswa->id);
        })
            ->where('transaction_status', 'settlement')
            ->count();
        $totalPending = PembayaranSpp::whereHas('tagihanSpp', function ($query) use ($siswa) {
            $query->where('siswa_id', $siswa->id);
        })
            ->where('transaction_status', 'pending')
            ->count();

        return view('student.riwayat-pembayaran.index', compact(
            'siswa',
            'pembayaran',
            'totalTransaksi',
            'totalBerhasil',
            'totalPending'
        ));
    }
}