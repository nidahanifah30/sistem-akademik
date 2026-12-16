<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with([
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ])->latest()->get();

        return view('admin.schedule.index', compact('jadwal'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $guru = Guru::all();
        $mataPelajaran = MataPelajaran::all();
        $tahunAjaran = TahunAjaran::all();

        return view('admin.schedule.create', compact(
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'guru_id' => 'required|exists:guru,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:255',
        ]);
        Jadwal::create($validated);
        return redirect()
            ->route('admin.schedule.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jadwal = Jadwal::with([
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ])->findOrFail($id);

        return view('admin.schedule.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $kelas = Kelas::all();
        $guru = Guru::all();
        $mataPelajaran = MataPelajaran::all();
        $tahunAjaran = TahunAjaran::all();

        return view('admin.schedule.edit', compact(
            'jadwal',
            'kelas',
            'guru',
            'mataPelajaran',
            'tahunAjaran'
        ));
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'guru_id' => 'required|exists:guru,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:255',
        ]);
        $jadwal->update($validated);

        return redirect()
            ->route('admin.schedule.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        if ($jadwal->presensiSiswa()->exists() || $jadwal->nilai()->exists()) {
            return redirect()
                ->route('admin.schedule.index')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah digunakan dalam presensi atau penilaian.');
        }
        $jadwal->delete();

        return redirect()
            ->route('admin.schedule.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}