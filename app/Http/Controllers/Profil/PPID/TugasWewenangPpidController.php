<?php

namespace App\Http\Controllers\Profil\PPID;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TugasWewenangPpidController extends Controller
{
    public function index()
    {
        return view('profil.ppid.tugas-wewenang-ppid');
    }
}
