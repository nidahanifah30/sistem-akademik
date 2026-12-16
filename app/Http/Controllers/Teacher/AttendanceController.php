<?php

namespace App\Http\Controllers\Teacher;

use Illuminate\Routing\Controller;
use App\Models\Jadwal;
use App\Models\PresensiSiswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    // Mengambil data guru yang sedang login
    private function guruLogin()
    {
        $guru = Auth::user()->guru;
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan.');
        }
        return $guru;
    }

    public function index()
    {
        $guru = $this->guruLogin();
        // Hanya mengambil jadwal milik guru yang login
        $jadwal = Jadwal::with([
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ])
            ->where('guru_id', $guru->id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();
        return view('teacher.attendance.index', compact('jadwal'));
    }

    public function create(Request $request, $jadwal)
    {
        $guru = $this->guruLogin();
        // Memastikan jadwal merupakan jadwal milik guru yang login
        $jadwal = Jadwal::with([
            'kelas.siswa',
            'mataPelajaran',
            'tahunAjaran'
        ])
            ->where('guru_id', $guru->id)
            ->findOrFail($jadwal);
        // Mengambil tanggal yang dipilih, default hari ini
        $tanggal = $request->input('tanggal', now()->toDateString());
        // Mengambil presensi yang sudah tersimpan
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
        $guru = $this->guruLogin();
        // Validasi data presensi
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'presensi' => 'required|array',
            'presensi.*.status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'presensi.*.keterangan' => 'nullable|string',
        ]);
        // Memastikan jadwal merupakan jadwal milik guru yang login
        $jadwal = Jadwal::with('kelas.siswa')
            ->where('guru_id', $guru->id)
            ->findOrFail($jadwal);
        // Mengambil ID seluruh siswa dalam kelas
        $idSiswaKelas = $jadwal->kelas->siswa->pluck('id')->toArray();
        // Memastikan siswa yang dikirim berasal dari kelas pada jadwal
        $idSiswaInput = array_map(
            'intval',
            array_keys($validated['presensi'])
        );
        if (array_diff($idSiswaInput, $idSiswaKelas)) {
            return back()->withErrors([
                'presensi' => 'Terdapat siswa yang tidak termasuk dalam kelas ini.'
            ])->withInput();
        }
        // Memastikan seluruh siswa kelas mendapatkan status presensi
        if (
            count($idSiswaInput) !== count($idSiswaKelas) ||
            array_diff($idSiswaKelas, $idSiswaInput)
        ) {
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
        $guru = $this->guruLogin();
        // Validasi filter laporan
        $validated = $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        // Mengambil kelas yang terdapat pada jadwal guru
        $kelasList = Kelas::whereIn(
            'id',
            Jadwal::select('kelas_id')
                ->where('guru_id', $guru->id)
        )
            ->orderBy('nama_kelas')
            ->get();

        // Mengambil mata pelajaran yang terdapat pada jadwal guru
        $mataPelajaranList = MataPelajaran::whereIn(
            'id',
            Jadwal::select('mata_pelajaran_id')
                ->where('guru_id', $guru->id)
        )
            ->orderBy('nama_mapel')
            ->get();

        // Query dasar hanya untuk presensi dari jadwal guru
        $query = PresensiSiswa::query()
            ->join('siswa', 'presensi_siswa.siswa_id', '=', 'siswa.id')
            ->join('jadwal', 'presensi_siswa.jadwal_id', '=', 'jadwal.id')
            ->join('kelas', 'jadwal.kelas_id', '=', 'kelas.id')
            ->where('jadwal.guru_id', $guru->id);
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