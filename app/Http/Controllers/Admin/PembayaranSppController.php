<?php

namespace App\Http\Controllers\Admin;

use App\Models\PembayaranSpp;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PembayaranSppController extends Controller
{
    public function index()
    {
        $pembayaran = PembayaranSpp::with('tagihanSpp.siswa')
            ->latest()
            ->paginate(10);
        $totalTransaksi = PembayaranSpp::count();
        $totalBerhasil = PembayaranSpp::where('transaction_status', 'settlement')->count();
        $totalPending = PembayaranSpp::where('transaction_status', 'pending')->count();
        $totalNominalBerhasil = PembayaranSpp::where('transaction_status', 'settlement')->sum('gross_amount');

        return view('admin.pembayaran-spp.index', compact(
            'pembayaran',
            'totalTransaksi',
            'totalBerhasil',
            'totalPending',
            'totalNominalBerhasil'
        ));
    }

    public function report(Request $request)
    {
        // Validasi filter laporan
        $validated = $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|min:2020|max:2100',
            'status' => 'nullable|in:settlement,pending,expire,cancel,deny,refund',
        ]);
        // Query dasar transaksi pembayaran
        $query = PembayaranSpp::with('tagihanSpp.siswa');

        // Filter berdasarkan periode tagihan SPP
        if (!empty($validated['bulan']) || !empty($validated['tahun'])) {
            $query->whereHas('tagihanSpp', function ($q) use ($validated) {
                if (!empty($validated['bulan'])) {
                    $q->where('bulan', $validated['bulan']);
                }
                if (!empty($validated['tahun'])) {
                    $q->where('tahun', $validated['tahun']);
                }
            });
        }

        // Filter status pembayaran
        if (!empty($validated['status'])) {
            $query->where('transaction_status', $validated['status']);
        }

        // Data transaksi berdasarkan filter
        $pembayaran = (clone $query)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Ringkasan transaksi berdasarkan filter
        $totalTransaksi = (clone $query)->count();
        $totalBerhasil = (clone $query)
            ->where('transaction_status', 'settlement')
            ->count();
        $totalPending = (clone $query)
            ->where('transaction_status', 'pending')
            ->count();
        $totalNominalBerhasil = (clone $query)
            ->where('transaction_status', 'settlement')
            ->sum('gross_amount');

        return view('admin.pembayaran-spp.report', compact(
            'pembayaran',
            'totalTransaksi',
            'totalBerhasil',
            'totalPending',
            'totalNominalBerhasil'
        ));
    }
}