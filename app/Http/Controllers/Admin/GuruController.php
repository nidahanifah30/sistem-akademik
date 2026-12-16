<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::latest()->get();
        return view('admin.teacher.index', compact('guru'));
    }

    public function create()
    {
        return view('admin.teacher.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nip' => 'required|string|max:255|unique:guru,nip|unique:users,username',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,tidak aktif',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $foto = $request->file('foto');
        $namaFoto = null;
        if ($foto) {
            $namaFoto = $foto->hashName();
            $foto->storeAs('foto-guru', $namaFoto, 'public');
        }
        try {
            DB::transaction(function () use ($request, $namaFoto) {
                // Membuat akun login guru
                $user = User::create([
                    'name' => $request->nama,
                    'username' => $request->nip,
                    'email' => $request->email,
                    'password' => $request->password,
                    'role' => 'guru',
                ]);
                // Membuat data identitas guru
                Guru::create([
                    'user_id' => $user->id,
                    'nip' => $request->nip,
                    'nama' => $request->nama,
                    'foto' => $namaFoto,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'alamat' => $request->alamat,
                    'no_telepon' => $request->no_telepon,
                    'status' => $request->status,
                ]);
            });
        } catch (\Throwable $e) {
            if ($namaFoto) {
                Storage::disk('public')->delete('foto-guru/' . $namaFoto);
            }
            throw $e;
        }
        return redirect()
            ->route('admin.teacher.index')
            ->with('success', 'Data guru dan akun login berhasil ditambahkan.');
    }

    public function show($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.teacher.show', compact('guru'));
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        $users = User::where('role', 'guru')
            ->where(function ($query) use ($guru) {
                $query->whereDoesntHave('guru')
                    ->orWhere('id', $guru->user_id);
            })
            ->get();
        return view('admin.teacher.edit', compact('guru', 'users'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $request->validate([
            'nip' => [
                'required',
                'string',
                'max:255',
                Rule::unique('guru', 'nip')->ignore($guru->id),
                Rule::unique('users', 'username')->ignore($guru->user_id),
            ],
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,tidak aktif',
            // Foto boleh dikosongkan ketika edit
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        // Foto lama
        $fotoLama = $guru->foto;
        $namaFoto = $fotoLama;
        // Upload foto baru jika dipilih
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = $foto->hashName();
            $foto->storeAs('foto-guru', $namaFoto, 'public');
        }
        try {
            DB::transaction(function () use ($request, $guru, $namaFoto) {
                // Perbarui akun pengguna
                $guru->user->update([
                    'name' => $request->nama,
                    'username' => $request->nip,
                ]);
                // Perbarui data guru
                $guru->update([
                    'nip' => $request->nip,
                    'nama' => $request->nama,
                    'foto' => $namaFoto,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'alamat' => $request->alamat,
                    'no_telepon' => $request->no_telepon,
                    'status' => $request->status,
                ]);
            });
        } catch (\Throwable $e) {
            if ($request->hasFile('foto')) {
                Storage::disk('public')->delete('foto-guru/' . $namaFoto);
            }
            throw $e;
        }
        // Hapus foto lama setelah foto baru berhasil disimpan
        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete('foto-guru/' . $fotoLama);
        }
        return redirect()
            ->route('admin.teacher.index')
            ->with('success', 'Data guru dan akun login berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        if ($guru->kelasWali()->exists() || $guru->jadwal()->exists()) {
            return redirect()
                ->route('admin.teacher.index')
                ->with('error', 'Data guru tidak dapat dihapus karena masih digunakan.');
        }
        $fotoLama = $guru->foto;
        $guru->delete();
        if ($fotoLama) {
            Storage::disk('public')->delete('foto-guru/' . $fotoLama);
        }
        return redirect()
            ->route('admin.teacher.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}