<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;


class TeacherController extends Controller
{
    public function index()
    {
        return view('landing.teachers');
    }
}
