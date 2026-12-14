<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanSppController extends Controller
{
    // Menampilkan daftar tagihan SPP
    public function index()
    {
        $tagihan = TagihanSpp::with('siswa')
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->paginate(10);
        $totalTagihan = TagihanSpp::count();
        $totalLunas = TagihanSpp::where('status', 'lunas')->count();
        $totalBelumBayar = TagihanSpp::where('status', 'belum_bayar')->count();
        $totalTunggakan = TagihanSpp::where('status', 'belum_bayar')->sum('nominal');
        return view('admin.tagihan-spp.index', compact(
            'tagihan',
            'totalTagihan',
            'totalLunas',
            'totalBelumBayar',
            'totalTunggakan'
        ));
    }
    // Menampilkan form pembuatan tagihan
    public function create()
    {
        return view('admin.tagihan-spp.create');
    }
    // Menyimpan tagihan SPP untuk seluruh siswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'nominal' => 'required|integer|min:1',
            'tanggal_jatuh_tempo' => 'required|date',
        ]);
        $jumlahBerhasil = 0;
        $jumlahDilewati = 0;
        DB::transaction(function () use (
            $validated,
            &$jumlahBerhasil,
            &$jumlahDilewati
        ) {
            $siswaList = Siswa::select('id')->get();
            foreach ($siswaList as $siswa) {
                $tagihan = TagihanSpp::firstOrCreate(
                    [
                        'siswa_id' => $siswa->id,
                        'bulan' => $validated['bulan'],
                        'tahun' => $validated['tahun'],
                    ],
                    [
                        'nominal' => $validated['nominal'],
                        'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                        'status' => 'belum_bayar',
                    ]
                );
                if ($tagihan->wasRecentlyCreated) {
                    $jumlahBerhasil++;
                } else {
                    $jumlahDilewati++;
                }
            }
        });

        return redirect()
            ->route('admin.tagihan-spp.index')
            ->with(
                'success',
                "Berhasil membuat {$jumlahBerhasil} tagihan SPP. {$jumlahDilewati} tagihan dilewati karena sudah tersedia."
            );
    }
}