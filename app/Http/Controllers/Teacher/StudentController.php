<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Siswa;

class StudentController extends Controller
{
    public function index()
    {
        // Mengambil data siswa beserta informasi kelas
        $siswa = Siswa::with('kelas')
            ->orderBy('nama')
            ->get();
        return view('teacher.student.index', compact('siswa'));
    }
}