<?php

namespace App\Http\Controllers\StandarLayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KanalLayananInformasiController extends Controller
{
    public function index()
    {
        return view('standar-layanan.kanal-layanan-informasi');
    }
}
