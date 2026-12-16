<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Kelas;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::latest()->get();
        return view('admin.student.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.student.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nis' => 'required|string|max:255|unique:siswa,nis|unique:users,username',
            'nisn' => 'required|string|max:255|unique:siswa,nisn',
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tahun_masuk' => 'required|integer|min:1901|max:2155',
        ]);

        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = $foto->hashName();
            $foto->storeAs('foto-siswa', $namaFoto, 'public');
        }
        try {
            DB::transaction(function () use ($validated, $namaFoto) {
                $user = User::create([
                    'name' => $validated['nama'],
                    'username' => $validated['nis'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'siswa',
                ]);

                Siswa::create([
                    'user_id' => $user->id,
                    'kelas_id' => $validated['kelas_id'],
                    'nis' => $validated['nis'],
                    'nisn' => $validated['nisn'],
                    'nama' => $validated['nama'],
                    'foto' => $namaFoto,
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'no_telepon' => $validated['no_telepon'] ?? null,
                    'tahun_masuk' => $validated['tahun_masuk'],
                ]);
            });
        } catch (\Throwable $e) {
            if ($namaFoto) {
                Storage::disk('public')->delete('foto-siswa/' . $namaFoto);
            }
            throw $e;
        }

        return redirect()
            ->route('admin.student.index')
            ->with('success', 'Data siswa dan akun login berhasil ditambahkan.');
    }

    public function show($id)
    {
        $student = Siswa::findOrFail($id);
        return view('admin.student.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('admin.student.edit', compact('student', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $student = Siswa::findOrFail($id);
        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:255',
                Rule::unique('siswa', 'nis')->ignore($student->id),
            ],
            'nisn' => [
                'required',
                'string',
                'max:255',
                Rule::unique('siswa', 'nisn')->ignore($student->id),
            ],
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tahun_masuk' => 'required|integer|min:1901|max:2155',
        ]);
        $namaFotoBaru = null;
        $fotoLama = $student->foto;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFotoBaru = $foto->hashName();
            $foto->storeAs('foto-siswa', $namaFotoBaru, 'public');
        }
        try {
            DB::transaction(function () use ($student, $validated, $namaFotoBaru) {
                $dataSiswa = [
                    'nis' => $validated['nis'],
                    'nisn' => $validated['nisn'],
                    'nama' => $validated['nama'],
                    'kelas_id' => $validated['kelas_id'],
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'no_telepon' => $validated['no_telepon'] ?? null,
                    'tahun_masuk' => $validated['tahun_masuk'],
                ];
                if ($namaFotoBaru) {
                    $dataSiswa['foto'] = $namaFotoBaru;
                }
                $student->update($dataSiswa);
                $student->user->update([
                    'name' => $validated['nama'],
                    'username' => $validated['nis'],
                ]);
            });
        } catch (\Throwable $e) {
            if ($namaFotoBaru) {
                Storage::disk('public')->delete('foto-siswa/' . $namaFotoBaru);
            }
            throw $e;
        }
        // Hapus foto lama setelah data berhasil diperbarui.
        if ($namaFotoBaru && $fotoLama) {
            Storage::disk('public')->delete('foto-siswa/' . $fotoLama);
        }
        return redirect()
            ->route('admin.student.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $student = Siswa::findOrFail($id);
        $fotoLama = $student->foto;
        $student->delete();
        if ($fotoLama) {
            Storage::disk('public')->delete('foto-siswa/' . $fotoLama);
        }

        return redirect()
            ->route('admin.student.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}