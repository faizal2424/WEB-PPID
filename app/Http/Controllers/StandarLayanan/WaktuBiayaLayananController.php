<?php

namespace App\Http\Controllers\StandarLayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WaktuBiayaLayananController extends Controller
{
    public function index()
    {
        return view('standar-layanan.waktu-biaya-layanan');
    }
}
