<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\User;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::latest()->get();
        return view('admin.teacher.index', compact('guru'));
    }

    public function create()
    {
        $users = User::where('role', 'guru')
            ->whereDoesntHave('guru')
            ->get();

        return view('admin.teacher.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:guru,user_id',
            'nip' => 'required|string|max:255|unique:guru,nip',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        User::where('id', $validated['user_id'])
            ->where('role', 'guru')
            ->firstOrFail();

        Guru::create($validated);

        return redirect()->route('admin.teacher.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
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

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:guru,user_id,' . $id,
            'nip' => 'required|string|max:255|unique:guru,nip,' . $id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        User::where('id', $validated['user_id'])
            ->where('role', 'guru')
            ->firstOrFail();

        $guru->update($validated);

        return redirect()->route('admin.teacher.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);

        if ($guru->kelasWali()->exists() || $guru->jadwal()->exists()) {
            return redirect()->route('admin.teacher.index')
                ->with('error', 'Data guru tidak dapat dihapus karena masih digunakan.');
        }

        $guru->delete();

        return redirect()->route('admin.teacher.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}