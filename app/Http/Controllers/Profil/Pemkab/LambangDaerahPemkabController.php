<?php

namespace App\Http\Controllers\Profil\Pemkab;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LambangDaerahPemkabController extends Controller
{
    public function index()
    {
        return view('profil.pemkab.lambang-daerah-pemkab');
    }
}
