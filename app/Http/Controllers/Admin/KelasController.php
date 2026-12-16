<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\TahunAjaran;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::latest()->get();
        return view('admin.class.index', compact('kelas'));
    }

    public function create()
    {
        $guru = Guru::all();
        $tahunAjaran = TahunAjaran::all();
        return view('admin.class.create', compact('guru', 'tahunAjaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama_kelas')
                    ->where('tahun_ajaran_id', $request->tahun_ajaran_id),
            ],
            'tingkat' => 'required|in:X,XI,XII',
            'wali_kelas_id' => 'nullable|exists:guru,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);
        Kelas::create($validated);
        return redirect()
            ->route('admin.class.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('admin.class.show', compact('kelas'));
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $guru = Guru::all();
        $tahunAjaran = TahunAjaran::all();
        return view('admin.class.edit', compact('kelas', 'guru', 'tahunAjaran'));
    }


    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama_kelas')
                    ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
                    ->ignore($kelas->id),
            ],
            'tingkat' => 'required|in:X,XI,XII',
            'wali_kelas_id' => 'nullable|exists:guru,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);
        $kelas->update($validated);
        return redirect()
            ->route('admin.class.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()
            ->route('admin.class.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
