<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\PresensiSiswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index()
    {
        // Mengambil daftar jadwal beserta informasi terkait
        $jadwal = Jadwal::with([
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ])
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();
        return view('teacher.attendance.index', compact('jadwal'));
    }

    public function create(Request $request, $jadwal)
    {
        // Mengambil jadwal beserta data kelas, siswa, mata pelajaran, dan tahun ajaran
        $jadwal = Jadwal::with([
            'kelas.siswa',
            'mataPelajaran',
            'tahunAjaran'
        ])->findOrFail($jadwal);
        // Mengambil tanggal yang dipilih, default hari ini
        $tanggal = $request->input('tanggal', now()->toDateString());
        // Mengambil presensi yang sudah tersimpan pada jadwal dan tanggal tersebut
        $presensi = PresensiSiswa::where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('siswa_id');
        return view('teacher.attendance.create', compact(
            'jadwal',
            'tanggal',
            'presensi'
        ));
    }

    public function store(Request $request, $jadwal)
    {
        // Validasi data presensi
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'presensi' => 'required|array',
            'presensi.*.status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'presensi.*.keterangan' => 'nullable|string',
        ]);
        // Mengambil jadwal beserta siswa dalam kelas
        $jadwal = Jadwal::with('kelas.siswa')->findOrFail($jadwal);
        // Memastikan semua siswa yang dikirim berasal dari kelas pada jadwal
        $idSiswaKelas = $jadwal->kelas->siswa->pluck('id')->toArray();
        if (array_diff(array_keys($validated['presensi']), $idSiswaKelas)) {
            return back()->withErrors([
                'presensi' => 'Terdapat siswa yang tidak termasuk dalam kelas ini.'
            ])->withInput();
        }
        // Memastikan seluruh siswa kelas mendapatkan status presensi
        if (count($validated['presensi']) !== count($idSiswaKelas)) {
            return back()->withErrors([
                'presensi' => 'Semua siswa harus memiliki status kehadiran.'
            ])->withInput();
        }
        // Menyimpan atau memperbarui presensi siswa
        DB::transaction(function () use ($validated, $jadwal) {
            foreach ($validated['presensi'] as $siswaId => $data) {
                PresensiSiswa::updateOrCreate(
                    [
                        'siswa_id' => $siswaId,
                        'jadwal_id' => $jadwal->id,
                        'tanggal' => $validated['tanggal'],
                    ],
                    [
                        'status_kehadiran' => $data['status_kehadiran'],
                        'keterangan' => $data['keterangan'] ?? null,
                    ]
                );
            }
        });
        return redirect()
            ->route('teacher.attendance.index')
            ->with('success', 'Presensi siswa berhasil disimpan.');
    }

    public function report(Request $request)
    {
        // Validasi filter laporan
        $validated = $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);
        // Mengambil daftar kelas untuk filter
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        // Mengambil daftar mata pelajaran untuk filter
        $mataPelajaranList = MataPelajaran::orderBy('nama_mapel')->get();
        // Query dasar data presensi
        $query = PresensiSiswa::query()
            ->join('siswa', 'presensi_siswa.siswa_id', '=', 'siswa.id')
            ->join('jadwal', 'presensi_siswa.jadwal_id', '=', 'jadwal.id')
            ->join('kelas', 'jadwal.kelas_id', '=', 'kelas.id');
        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->where('jadwal.kelas_id', $validated['kelas_id']);
        }
        // Filter berdasarkan mata pelajaran
        if ($request->filled('mata_pelajaran_id')) {
            $query->where(
                'jadwal.mata_pelajaran_id',
                $validated['mata_pelajaran_id']
            );
        }
        // Filter berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'presensi_siswa.tanggal',
                '>=',
                $validated['tanggal_mulai']
            );
        }
        // Filter berdasarkan tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'presensi_siswa.tanggal',
                '<=',
                $validated['tanggal_selesai']
            );
        }
        // Menghitung total setiap status kehadiran
        $ringkasan = (clone $query)
            ->selectRaw("
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'izin' THEN 1 ELSE 0 END) as total_izin,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as total_sakit,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'alpa' THEN 1 ELSE 0 END) as total_alpa
            ")
            ->first();
        // Mengambil rekap presensi setiap siswa
        $rekap = (clone $query)
            ->select(
                'siswa.id',
                'siswa.nis',
                'siswa.nama',
                'kelas.nama_kelas'
            )
            ->selectRaw("
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'alpa' THEN 1 ELSE 0 END) as alpa
            ")
            ->groupBy(
                'siswa.id',
                'siswa.nis',
                'siswa.nama',
                'kelas.nama_kelas'
            )
            ->orderBy('siswa.nama')
            ->get();
        // Mengirim data ke halaman laporan
        return view('teacher.attendance.report', [
            'kelasList' => $kelasList,
            'mataPelajaranList' => $mataPelajaranList,
            'totalHadir' => $ringkasan->total_hadir ?? 0,
            'totalIzin' => $ringkasan->total_izin ?? 0,
            'totalSakit' => $ringkasan->total_sakit ?? 0,
            'totalAlpa' => $ringkasan->total_alpa ?? 0,
            'rekap' => $rekap,
        ]);
    }
}