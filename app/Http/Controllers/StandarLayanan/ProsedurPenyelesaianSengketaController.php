<?php

namespace App\Http\Controllers\StandarLayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProsedurPenyelesaianSengketaController extends Controller
{
    public function index()
    {
        return view('standar-layanan.prosedur-penyelesaian-sengketa', [
            'gambar' => 'img/standar-layanan/...' //lengkapi dengan gambar yang sesuai
        ]);
    } 
}
