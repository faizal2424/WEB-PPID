<?php

namespace App\Http\Controllers\StandarLayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProsedurPenangananSengketaController extends Controller
{
    public function index()
    {
        return view('standar-layanan.prosedur-penanganan-sengketa', [
            'gambar' => 'img/standar-layanan/...' //lengkapi dengan gambar yang sesuai
        ]);
    } 
}
