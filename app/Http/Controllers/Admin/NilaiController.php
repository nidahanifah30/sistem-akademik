<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    // Menampilkan seluruh data penilaian
    public function index()
    {
        $nilai = Nilai::with([
            'siswa',
            'jadwal.kelas',
            'jadwal.guru',
            'jadwal.mataPelajaran',
            'jadwal.tahunAjaran'
        ])->latest()->get();

        return view('admin.assessment.index', compact('nilai'));
    }

    // Menampilkan detail penilaian
    public function show($id)
    {
        $nilai = Nilai::with([
            'siswa',
            'jadwal.kelas',
            'jadwal.guru',
            'jadwal.mataPelajaran',
            'jadwal.tahunAjaran'
        ])->findOrFail($id);

        return view('admin.assessment.show', compact('nilai'));
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $siswa = Siswa::orderBy('nama')->get();
        $jadwal = Jadwal::with([
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ])->get();

        return view('admin.assessment.edit', compact(
            'nilai',
            'siswa',
            'jadwal'
        ));
    }

    // Memperbarui data penilaian
    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jadwal_id' => 'required|exists:jadwal,id',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
            'status_publikasi' => 'required|boolean',
        ]);

        // Menghitung nilai akhir
        $nilaiAkhir = round(
            ($validated['nilai_tugas'] * 0.30) +
            ($validated['nilai_uts'] * 0.30) +
            ($validated['nilai_uas'] * 0.40),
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

        // Memperbarui data nilai
        $nilai->update([
            'siswa_id' => $validated['siswa_id'],
            'jadwal_id' => $validated['jadwal_id'],
            'nilai_tugas' => $validated['nilai_tugas'],
            'nilai_uts' => $validated['nilai_uts'],
            'nilai_uas' => $validated['nilai_uas'],
            'nilai_akhir' => $nilaiAkhir,
            'nilai_huruf' => $nilaiHuruf,
            'status_publikasi' => $validated['status_publikasi'],
        ]);

        return redirect()
            ->route('admin.assessment.index')
            ->with('success', 'Data penilaian berhasil diperbarui.');
    }

    // Menghapus data penilaian
    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();
        return redirect()
            ->route('admin.assessment.index')
            ->with('success', 'Data penilaian berhasil dihapus.');
    }

    // Menampilkan rekap penilaian
    public function report(Request $request)
    {
        // Validasi filter
        $validated = $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
        ]);

        // Data untuk pilihan filter
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaranList = MataPelajaran::orderBy('nama_mapel')->get();

        // Query dasar penilaian
        $query = Nilai::query()
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->join('jadwal', 'nilai.jadwal_id', '=', 'jadwal.id')
            ->join('kelas', 'jadwal.kelas_id', '=', 'kelas.id')
            ->join(
                'mata_pelajaran',
                'jadwal.mata_pelajaran_id',
                '=',
                'mata_pelajaran.id'
            );

        // Filter kelas
        if ($request->filled('kelas_id')) {
            $query->where('jadwal.kelas_id', $validated['kelas_id']);
        }

        // Filter mata pelajaran
        if ($request->filled('mata_pelajaran_id')) {
            $query->where(
                'jadwal.mata_pelajaran_id',
                $validated['mata_pelajaran_id']
            );
        }

        // Ringkasan nilai
        $ringkasan = (clone $query)
            ->whereNotNull('nilai.nilai_akhir')
            ->selectRaw('
                COUNT(nilai.id) as total_dinilai,
                AVG(nilai.nilai_akhir) as rata_rata,
                MAX(nilai.nilai_akhir) as nilai_tertinggi,
                MIN(nilai.nilai_akhir) as nilai_terendah
            ')
            ->first();

        // Rekap nilai setiap siswa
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

        return view('admin.assessment.report', [
            'kelasList' => $kelasList,
            'mataPelajaranList' => $mataPelajaranList,
            'totalDinilai' => $ringkasan->total_dinilai ?? 0,
            'rataRata' => $ringkasan->rata_rata ?? 0,
            'nilaiTertinggi' => $ringkasan->nilai_tertinggi ?? 0,
            'nilaiTerendah' => $ringkasan->nilai_terendah ?? 0,
            'rekap' => $rekap,
        ]);
    }

    // Publikasi atau membatalkan publikasi nilai
    public function publish($id)
    {
        $nilai = Nilai::findOrFail($id);
        // Memastikan seluruh komponen nilai sudah tersedia
        if (
            $nilai->nilai_tugas === null ||
            $nilai->nilai_uts === null ||
            $nilai->nilai_uas === null ||
            $nilai->nilai_akhir === null ||
            $nilai->nilai_huruf === null
        ) {
            return redirect()
                ->route('admin.assessment.index')
                ->with('error', 'Nilai belum lengkap sehingga tidak dapat dipublikasikan.');
        }

        // Mengubah status publikasi
        $nilai->update([
            'status_publikasi' => !$nilai->status_publikasi,
        ]);
        $pesan = $nilai->status_publikasi
            ? 'Nilai berhasil dipublikasikan.'
            : 'Publikasi nilai berhasil dibatalkan.';

        return redirect()
            ->route('admin.assessment.index')
            ->with('success', $pesan);
    }
}