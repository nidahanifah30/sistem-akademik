<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PresensiSiswa;
use App\Models\User;

class PresensiSiswaController extends Controller
{
    public function index()
    {
        $presensiSiswa = PresensiSiswa::latest()->get();
        return view('admin.attendance.index', compact('presensiSiswa'));
    }

    public function create()
    {
        return view('admin.attendance.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'jadwal_id' => 'required|exists:jadwal,id',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
        ]);

        PresensiSiswa::create($validated);

        return redirect()
            ->route('admin.presensi.index')
            ->with('success', 'Data presensi siswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $presensiSiswa = PresensiSiswa::findOrFail($id);
        return view('admin.attendance.show', compact('presensiSiswa'));
    }

    public function edit($id)
    {
        $presensiSiswa = PresensiSiswa::findOrFail($id);
        return view('admin.attendance.edit', compact('presensiSiswa'));
    }

    public function update(Request $request, $id)
    {
        $presensiSiswa = PresensiSiswa::findOrFail($id);

        $validated = $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'jadwal_id' => 'required|exists:jadwal,id',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
        ]);

        $presensiSiswa->update($validated);

        return redirect()
            ->route('admin.attendance.index')
            ->with('success', 'Data presensi siswa berhasil diperbarui.');
    }
}
