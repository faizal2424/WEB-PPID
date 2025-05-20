<?php

namespace App\Http\Controllers\StandarLayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProsedurPengajuanKeberatanController extends Controller
{
    public function index()
    {
        return view('standar-layanan.prosedur-pengajuan-keberatan', [
            'gambar' => 'img/standar-layanan/prosedur-pengajuan-keberatan.png'
        ]);
    }  
}
