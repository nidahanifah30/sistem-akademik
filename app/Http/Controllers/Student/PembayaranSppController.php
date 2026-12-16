<?php

namespace App\Http\Controllers\Student;

use Illuminate\Routing\Controller;
use App\Models\PembayaranSpp;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class PembayaranSppController extends Controller
{
    public function index()
    {
        // Mengambil data siswa berdasarkan akun yang sedang login
        $user = Auth::user();
        $siswa = $user->siswa;
        if (!$siswa) {
            throw new RuntimeException('Data siswa tidak ditemukan untuk akun ini.');
        }

        // Mengambil transaksi pembayaran milik siswa yang sedang login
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