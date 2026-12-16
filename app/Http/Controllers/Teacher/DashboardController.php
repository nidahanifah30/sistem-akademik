<?php

namespace App\Http\Controllers\Teacher;

use Illuminate\Routing\Controller;
use App\Models\Jadwal;
use App\Models\PresensiSiswa;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data guru yang sedang login
        $guru = Auth::user()->guru;
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan.');
        }
        // Mengambil tahun ajaran yang sedang aktif
        $tahunAjaranAktif = TahunAjaran::where('status_aktif', true)
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->first();
        // Query dasar jadwal milik guru
        $queryJadwal = Jadwal::with([
            'kelas.siswa',
            'mataPelajaran',
            'tahunAjaran'
        ])
            ->where('guru_id', $guru->id);
        // Jika terdapat tahun ajaran aktif, batasi jadwal pada tahun tersebut
        if ($tahunAjaranAktif) {
            $queryJadwal->where(
                'tahun_ajaran_id',
                $tahunAjaranAktif->id
            );
        }
        // Mengambil seluruh jadwal guru sesuai tahun ajaran
        $semuaJadwal = $queryJadwal->get();
        // Menghitung jumlah kelas unik yang diajar
        $totalKelasDiajar = $semuaJadwal
            ->pluck('kelas_id')
            ->unique()
            ->count();
        // Menghitung jumlah siswa unik dari seluruh kelas yang diajar
        $totalSiswa = $semuaJadwal
            ->pluck('kelas.siswa')
            ->flatten()
            ->unique('id')
            ->count();
        // Menghitung jumlah mata pelajaran unik yang diampu
        $totalMapel = $semuaJadwal
            ->pluck('mata_pelajaran_id')
            ->unique()
            ->count();
        // Mengambil nama hari dalam bahasa Indonesia
        $daftarHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];
        $hariIni = $daftarHari[now()->dayOfWeekIso];
        // Mengambil jadwal mengajar hari ini
        $jadwalHariIni = $semuaJadwal
            ->where('hari', $hariIni)
            ->sortBy('jam_mulai')
            ->values();
        // Jumlah jadwal mengajar hari ini
        $totalJadwal = $jadwalHariIni->count();
        // Mengambil daftar kelas dan mata pelajaran yang diajar
        $kelasDiajar = $semuaJadwal
            ->unique(function ($item) {
                return $item->kelas_id . '-' . $item->mata_pelajaran_id;
            })
            ->map(function ($item) {
                $item->jumlah_siswa = $item->kelas
                    ? $item->kelas->siswa->count()
                    : 0;
                return $item;
            })
            ->values();
        // Menghitung rekap presensi siswa dari jadwal guru
        $queryPresensi = PresensiSiswa::whereHas('jadwal', function ($query) use (
            $guru,
            $tahunAjaranAktif
        ) {
            $query->where('guru_id', $guru->id);
            if ($tahunAjaranAktif) {
                $query->where(
                    'tahun_ajaran_id',
                    $tahunAjaranAktif->id
                );
            }
        });
        // Menghitung total setiap status kehadiran
        $rekapPresensi = (clone $queryPresensi)
            ->selectRaw("
                SUM(CASE WHEN status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as jumlah_hadir,
                SUM(CASE WHEN status_kehadiran = 'izin' THEN 1 ELSE 0 END) as jumlah_izin,
                SUM(CASE WHEN status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as jumlah_sakit,
                SUM(CASE WHEN status_kehadiran = 'alpa' THEN 1 ELSE 0 END) as jumlah_alpa
            ")
            ->first();
        // Mengirim data ke halaman dashboard guru
        return view('teacher.dashboard', [
            'totalKelasDiajar' => $totalKelasDiajar,
            'totalSiswa' => $totalSiswa,
            'totalMapel' => $totalMapel,
            'totalJadwal' => $totalJadwal,
            'jadwalHariIni' => $jadwalHariIni,
            'kelasDiajar' => $kelasDiajar,
            'jumlahHadir' => $rekapPresensi->jumlah_hadir ?? 0,
            'jumlahIzin' => $rekapPresensi->jumlah_izin ?? 0,
            'jumlahSakit' => $rekapPresensi->jumlah_sakit ?? 0,
            'jumlahAlpa' => $rekapPresensi->jumlah_alpa ?? 0,
            'tahunAjaranAktif' => $tahunAjaranAktif,
        ]);
    }
}