<?php

namespace App\Http\Controllers\StandarLayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProsedurPermohonanInformasiController extends Controller
{
    public function index()
    {
        return view('standar-layanan.prosedur-permohonan-informasi', [
            'gambar' => 'img/standar-layanan/prosedur-permohonan-informasi.png'
        ]);
    }    
}
