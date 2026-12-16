<?php

namespace App\Http\Controllers\Student;

use Illuminate\Routing\Controller;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\PresensiSiswa;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data siswa yang sedang login
        $user = Auth::user();
        $siswa = $user->siswa;
        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan untuk akun ini.');
        }
        // Mengambil relasi kelas siswa
        $siswa->load('kelas');
        // Mengambil tahun ajaran aktif berdasarkan status dan tanggal
        $tahunAjaranAktif = TahunAjaran::where('status_aktif', true)
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->first();
        // Nama kelas siswa
        $namaKelas = $siswa->kelas->nama_kelas ?? '-';
        //Jadwal Pelajaran
        $queryJadwal = Jadwal::with([
            'mataPelajaran',
            'guru',
            'kelas',
            'tahunAjaran',
        ])->where('kelas_id', $siswa->kelas_id);
        // Membatasi jadwal pada tahun ajaran aktif
        if ($tahunAjaranAktif) {
            $queryJadwal->where(
                'tahun_ajaran_id',
                $tahunAjaranAktif->id
            );
        } else {
            // Jika belum ada tahun ajaran aktif, jangan tampilkan jadwal.
            $queryJadwal->whereRaw('1 = 0');
        }
        $semuaJadwal = $queryJadwal->get();
        // Menghitung jumlah mata pelajaran unik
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
        
        // Mengambil jadwal pelajaran hari ini
        $jadwalHariIni = $semuaJadwal
            ->where('hari', $hariIni)
            ->sortBy('jam_mulai')
            ->values();

        //Nilai Akademik
        $queryNilai = Nilai::with([
            'jadwal.mataPelajaran',
        ])
            ->where('siswa_id', $siswa->id)
            ->where('status_publikasi', true)
            ->whereNotNull('nilai_akhir');
        // Membatasi nilai pada tahun ajaran aktif
        if ($tahunAjaranAktif) {
            $queryNilai->whereHas('jadwal', function ($query) use (
                $tahunAjaranAktif
            ) {
                $query->where(
                    'tahun_ajaran_id',
                    $tahunAjaranAktif->id
                );
            });
        } else {
            $queryNilai->whereRaw('1 = 0');
        }
        // Menghitung rata-rata nilai akhir
        $rataRataNilai = round(
            (float) (clone $queryNilai)->avg('nilai_akhir'),
            2
        );
        // Mengambil nilai terbaru
        $nilaiTerbaru = (clone $queryNilai)
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();
        //Rekap Presensi
        $queryPresensi = PresensiSiswa::where(
            'siswa_id',
            $siswa->id
        );
        // Membatasi presensi pada tahun ajaran aktif
        if ($tahunAjaranAktif) {
            $queryPresensi->whereHas('jadwal', function ($query) use (
                $tahunAjaranAktif
            ) {
                $query->where(
                    'tahun_ajaran_id',
                    $tahunAjaranAktif->id
                );
            });
        } else {
            $queryPresensi->whereRaw('1 = 0');
        }

        // Menghitung jumlah setiap status kehadiran
        $rekapPresensi = (clone $queryPresensi)
            ->selectRaw("
                SUM(CASE WHEN status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as jumlah_hadir,
                SUM(CASE WHEN status_kehadiran = 'izin' THEN 1 ELSE 0 END) as jumlah_izin,
                SUM(CASE WHEN status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as jumlah_sakit,
                SUM(CASE WHEN status_kehadiran = 'alpa' THEN 1 ELSE 0 END) as jumlah_alpa
            ")
            ->first();
        $jumlahHadir = (int) ($rekapPresensi->jumlah_hadir ?? 0);
        $jumlahIzin = (int) ($rekapPresensi->jumlah_izin ?? 0);
        $jumlahSakit = (int) ($rekapPresensi->jumlah_sakit ?? 0);
        $jumlahAlpa = (int) ($rekapPresensi->jumlah_alpa ?? 0);
        // Menghitung persentase kehadiran
        $totalPresensi = $jumlahHadir
            + $jumlahIzin
            + $jumlahSakit
            + $jumlahAlpa;
        $persentaseKehadiran = $totalPresensi > 0
            ? round(($jumlahHadir / $totalPresensi) * 100, 2)
            : 0;

        //Mengirim Data ke Dashboard
        return view('student.dashboard', [
            'siswa' => $siswa,
            'namaKelas' => $namaKelas,
            'rataRataNilai' => $rataRataNilai,
            'persentaseKehadiran' => $persentaseKehadiran,
            'totalMapel' => $totalMapel,
            'jadwalHariIni' => $jadwalHariIni,
            'nilaiTerbaru' => $nilaiTerbaru,
            'jumlahHadir' => $jumlahHadir,
            'jumlahIzin' => $jumlahIzin,
            'jumlahSakit' => $jumlahSakit,
            'jumlahAlpa' => $jumlahAlpa,
            'tahunAjaranAktif' => $tahunAjaranAktif,
        ]);
    }
}
