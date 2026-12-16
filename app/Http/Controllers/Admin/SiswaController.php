<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tahun_masuk' => 'required|integer|min:1901|max:2155',
        ]);

        DB::transaction(function () use ($validated) {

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
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
                'tahun_masuk' => $validated['tahun_masuk'],
            ]);
        });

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
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tahun_masuk' => 'required|integer|min:1901|max:2155',
        ]);

        DB::transaction(function () use ($student, $validated) {

            $student->update([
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
            ]);

            $student->user->update([
                'name' => $validated['nama'],
                'username' => $validated['nis'],
            ]);
        });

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
