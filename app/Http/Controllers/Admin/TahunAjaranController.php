<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TahunAjaran;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjaran = TahunAjaran::latest()->get();
        return view('admin.academic-year.index', compact('tahunAjaran'));
    }

    public function create()
    {
        return view('admin.academic-year.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status_aktif' => 'required|boolean',
        ]);
        TahunAjaran::create($validated);
        return redirect()
            ->route('admin.academic-year.index')
            ->with('success', 'Data tahun ajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        return view('admin.academic-year.edit', compact('tahunAjaran'));
    }

    public function update(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        $validated = $request->validate([
            'nama_tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status_aktif' => 'required|boolean',
        ]);
        $tahunAjaran->update($validated);
        return redirect()
            ->route('admin.academic-year.index')
            ->with('success', 'Data tahun ajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        if ($tahunAjaran->kelas()->exists() || $tahunAjaran->jadwal()->exists()) {
            return redirect()
                ->route('admin.academic-year.index')
                ->with('error', 'Tahun Ajaran tidak dapat dihapus karena masih digunakan.');
        }
        $tahunAjaran->delete();
        return redirect()
            ->route('admin.academic-year.index')
            ->with('success', 'Data Tahun Ajaran Berhasil Dihapus');
    }

    public function show($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        return view('admin.academic-year.show', compact('tahunAjaran'));
    }
}
