<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller;

class AcademicController extends Controller
{
    public function index()
    {
        return view('landing.academic');
    }
}
