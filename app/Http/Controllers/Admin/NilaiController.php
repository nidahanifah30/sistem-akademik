<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\User;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Nilai::latest()->get();
        return view('admin.assessment.index', compact('nilai'));
    }

    public function create()
    {
        return view('admin.assessment.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        Nilai::create($validated);

        return redirect()
            ->route('admin.grade.index')
            ->with('success', 'Data nilai berhasil ditambahkan.');
    }

    public function show($id)
    {
        $nilai = Nilai::findOrFail($id);
        return view('admin.assessment.show', compact('nilai'));
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        return view('admin.assessment.edit', compact('nilai'));
    }

    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);

        $validated = $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $nilai->update($validated);

        return redirect()
            ->route('admin.assessment.index')
            ->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();

        return redirect()
            ->route('admin.assessment.index')
            ->with('success', 'Data nilai berhasil dihapus.');
    }
}
