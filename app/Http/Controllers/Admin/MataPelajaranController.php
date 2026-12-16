<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mataPelajaran = MataPelajaran::latest()->get();

        return view('admin.subject.index', compact('mataPelajaran'));
    }

    public function create()
    {
        return view('admin.subject.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|string|max:255|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|string|max:255',
            'jumlah_jam' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        MataPelajaran::create($validated);

        return redirect()
            ->route('admin.subject.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function show($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        return view('admin.subject.show', compact('mataPelajaran'));
    }

    public function edit($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        return view('admin.subject.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, $id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        $validated = $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:255',
                Rule::unique('mata_pelajaran', 'kode_mapel')
                    ->ignore($mataPelajaran->id),
            ],
            'nama_mapel' => 'required|string|max:255',
            'jumlah_jam' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $mataPelajaran->update($validated);

        return redirect()
            ->route('admin.subject.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        $mataPelajaran->delete();

        return redirect()
            ->route('admin.subject.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}