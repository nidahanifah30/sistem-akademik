<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data guru yang sedang login
        $guru = Auth::user()->guru;
        // Memastikan akun memiliki data guru
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan.');
        }
        // Mengambil jadwal berdasarkan guru yang login
        $query = Jadwal::with([
            'kelas',
            'mataPelajaran',
            'tahunAjaran'
        ])->where('guru_id', $guru->id);
        // Filter berdasarkan hari
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }
        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        // Mengurutkan jadwal berdasarkan hari dan jam
        $urutanHari = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];
        $jadwal = $query->get()
            ->sortBy(function ($item) use ($urutanHari) {
                return array_search($item->hari, $urutanHari)
                    . $item->jam_mulai;
            })
            ->values();
        return view('teacher.schedule.index', compact('jadwal'));
    }
}