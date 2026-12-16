<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use App\Models\PresensiSiswa;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresensiSiswaController extends Controller
{
    // Menampilkan seluruh data presensi
    public function index()
    {
        $presensiSiswa = PresensiSiswa::with([
            'siswa',
            'jadwal.kelas',
            'jadwal.guru',
            'jadwal.mataPelajaran',
            'jadwal.tahunAjaran'
        ])
            ->latest('tanggal')
            ->get();

        return view('admin.attendance.index', compact('presensiSiswa'));
    }

    // Menampilkan detail presensi
    public function show($id)
    {
        $presensiSiswa = PresensiSiswa::with([
            'siswa',
            'jadwal.kelas',
            'jadwal.guru',
            'jadwal.mataPelajaran',
            'jadwal.tahunAjaran'
        ])->findOrFail($id);

        return view('admin.attendance.show', compact('presensiSiswa'));
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $presensiSiswa = PresensiSiswa::findOrFail($id);
        $siswa = Siswa::orderBy('nama')->get();
        $jadwal = Jadwal::with([
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ])->get();

        return view('admin.attendance.edit', compact(
            'presensiSiswa',
            'siswa',
            'jadwal'
        ));
    }

    // Memperbarui data presensi
    public function update(Request $request, $id)
    {
        $presensiSiswa = PresensiSiswa::findOrFail($id);
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jadwal_id' => 'required|exists:jadwal,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);
        $presensiSiswa->update($validated);

        return redirect()
            ->route('admin.attendance.index')
            ->with('success', 'Data presensi siswa berhasil diperbarui.');
    }

    // Menghapus data presensi
    public function destroy($id)
    {
        $presensiSiswa = PresensiSiswa::findOrFail($id);
        $presensiSiswa->delete();

        return redirect()
            ->route('admin.attendance.index')
            ->with('success', 'Data presensi siswa berhasil dihapus.');
    }

    // Menampilkan rekap presensi seluruh siswa
    public function report(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaranList = MataPelajaran::orderBy('nama_mapel')->get();

        // Query seluruh data presensi
        $query = PresensiSiswa::query()
            ->join('siswa', 'presensi_siswa.siswa_id', '=', 'siswa.id')
            ->join('jadwal', 'presensi_siswa.jadwal_id', '=', 'jadwal.id')
            ->join('kelas', 'jadwal.kelas_id', '=', 'kelas.id');

        // Filter kelas
        if (!empty($validated['kelas_id'])) {
            $query->where('jadwal.kelas_id', $validated['kelas_id']);
        }

        // Filter mata pelajaran
        if (!empty($validated['mata_pelajaran_id'])) {
            $query->where(
                'jadwal.mata_pelajaran_id',
                $validated['mata_pelajaran_id']
            );
        }

        // Filter tanggal mulai
        if (!empty($validated['tanggal_mulai'])) {
            $query->whereDate(
                'presensi_siswa.tanggal',
                '>=',
                $validated['tanggal_mulai']
            );
        }

        // Filter tanggal selesai
        if (!empty($validated['tanggal_selesai'])) {
            $query->whereDate(
                'presensi_siswa.tanggal',
                '<=',
                $validated['tanggal_selesai']
            );
        }

        // Menghitung ringkasan seluruh presensi
        $ringkasan = (clone $query)
            ->selectRaw("
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'izin' THEN 1 ELSE 0 END) as total_izin,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as total_sakit,
                SUM(CASE WHEN presensi_siswa.status_kehadiran = 'alpa' THEN 1 ELSE 0 END) as total_alpa
            ")
            ->first();

        // Rekap presensi berdasarkan siswa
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

        return view('admin.attendance.report', [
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