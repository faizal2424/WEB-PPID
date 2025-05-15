<?php

namespace App\Http\Controllers\Profil\PPID;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StrukturOrganisasiPpidController extends Controller
{
    public function index()
    {
        return view('profil.ppid.struktur-organisasi-ppid');
    }
}
