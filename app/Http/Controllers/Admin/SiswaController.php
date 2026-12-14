<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::latest()->get();
        return view('admin.student.index', compact('siswa'));
    }

    public function create()
    {
        return view('admin.student.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:255|unique:students,nis',
            'nisn' => 'required|string|max:255|unique:students,nisn',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tahun_masuk' => 'required|integer|min:1901|max:2155',
        ]);

        Siswa::create($validated);

        return redirect()
            ->route('admin.student.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $student = Siswa::findOrFail($id);
        return view('admin.student.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Siswa::findOrFail($id);
        return view('admin.student.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:255',
                User::unique('students', 'nis')->ignore($student->id),
            ],
            'nisn' => [
                'required',
                'string',
                'max:255',
                User::unique('students', 'nisn')->ignore($student->id),
            ],
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tahun_masuk' => 'required|integer|min:1901|max:2155',
        ]);

        $student->update($validated);

        return redirect()
            ->route('admin.student.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $student = Siswa::findOrFail($id);

        // Opsional: tambahkan pengecekan relasi sebelum hapus jika sudah ada relasi di model Siswa     
        // if ($student->kelas()->exists() || $student->nilai()->exists()) {
        //     return redirect()
        //         ->route('admin.student.index')
        //         ->with('error', 'Data siswa tidak dapat dihapus karena masih digunakan.');
        // }

        $student->delete();

        return redirect()
            ->route('admin.student.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
