<?php

namespace App\Http\Controllers\Teacher;

use Illuminate\Routing\Controller;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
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
        return view('teacher.assessment.index', compact('jadwal'));
    }

    public function create($jadwal)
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
        // Mengambil nilai siswa yang sudah tersimpan
        $nilai = Nilai::where('jadwal_id', $jadwal->id)
            ->get()
            ->keyBy('siswa_id');
        return view('teacher.assessment.create', compact(
            'jadwal',
            'nilai'
        ));
    }

    public function store(Request $request, $jadwal)
    {
        $guru = $this->guruLogin();
        // Validasi data nilai
        $validated = $request->validate([
            'nilai' => 'required|array',
            'nilai.*.nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai.*.nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai.*.nilai_uas' => 'required|numeric|min:0|max:100',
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
            array_keys($validated['nilai'])
        );
        if (array_diff($idSiswaInput, $idSiswaKelas)) {
            return back()->withErrors([
                'nilai' => 'Terdapat siswa yang tidak termasuk dalam kelas ini.'
            ])->withInput();
        }
        // Memastikan seluruh siswa mendapatkan nilai
        if (
            count($idSiswaInput) !== count($idSiswaKelas) ||
            array_diff($idSiswaKelas, $idSiswaInput)
        ) {
            return back()->withErrors([
                'nilai' => 'Semua siswa harus memiliki nilai.'
            ])->withInput();
        }

        // Menyimpan atau memperbarui nilai siswa
        DB::transaction(function () use ($validated, $jadwal) {
            foreach ($validated['nilai'] as $siswaId => $data) {
                // Menghitung nilai akhir
                $nilaiAkhir = round(
                    ($data['nilai_tugas'] * 0.30) +
                    ($data['nilai_uts'] * 0.30) +
                    ($data['nilai_uas'] * 0.40),
                    2
                );
                // Konversi nilai angka menjadi nilai huruf
                if ($nilaiAkhir >= 85) {
                    $nilaiHuruf = 'A';
                } elseif ($nilaiAkhir >= 75) {
                    $nilaiHuruf = 'B';
                } elseif ($nilaiAkhir >= 65) {
                    $nilaiHuruf = 'C';
                } elseif ($nilaiAkhir >= 50) {
                    $nilaiHuruf = 'D';
                } else {
                    $nilaiHuruf = 'E';
                }

                // Menyimpan atau memperbarui data nilai
                Nilai::updateOrCreate(
                    [
                        'siswa_id' => $siswaId,
                        'jadwal_id' => $jadwal->id,
                    ],
                    [
                        'nilai_tugas' => $data['nilai_tugas'],
                        'nilai_uts' => $data['nilai_uts'],
                        'nilai_uas' => $data['nilai_uas'],
                        'nilai_akhir' => $nilaiAkhir,
                        'nilai_huruf' => $nilaiHuruf,
                    ]
                );
            }
        });

        return redirect()
            ->route('teacher.assessment.index')
            ->with('success', 'Nilai siswa berhasil disimpan.');
    }

    public function report(Request $request)
    {
        $guru = $this->guruLogin();
        // Validasi filter laporan
        $validated = $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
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
        // Query dasar hanya untuk penilaian dari jadwal guru
        $query = Nilai::query()
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->join('jadwal', 'nilai.jadwal_id', '=', 'jadwal.id')
            ->join('kelas', 'jadwal.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal.mata_pelajaran_id', '=', 'mata_pelajaran.id')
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

        // Menghitung ringkasan nilai
        $ringkasan = (clone $query)
            ->whereNotNull('nilai.nilai_akhir')
            ->selectRaw('
                COUNT(nilai.id) as total_dinilai,
                AVG(nilai.nilai_akhir) as rata_rata,
                MAX(nilai.nilai_akhir) as nilai_tertinggi,
                MIN(nilai.nilai_akhir) as nilai_terendah
            ')
            ->first();

        // Mengambil rekap penilaian setiap siswa
        $rekap = (clone $query)
            ->select(
                'siswa.id',
                'siswa.nis',
                'siswa.nama',
                'kelas.nama_kelas',
                'mata_pelajaran.nama_mapel',
                'nilai.nilai_tugas',
                'nilai.nilai_uts',
                'nilai.nilai_uas',
                'nilai.nilai_akhir',
                'nilai.nilai_huruf',
                'nilai.status_publikasi'
            )
            ->orderBy('siswa.nama')
            ->get();

        return view('teacher.assessment.report', [
            'kelasList' => $kelasList,
            'mataPelajaranList' => $mataPelajaranList,
            'totalDinilai' => $ringkasan->total_dinilai ?? 0,
            'rataRata' => $ringkasan->rata_rata ?? 0,
            'nilaiTertinggi' => $ringkasan->nilai_tertinggi ?? 0,
            'nilaiTerendah' => $ringkasan->nilai_terendah ?? 0,
            'rekap' => $rekap,
        ]);
    }
}