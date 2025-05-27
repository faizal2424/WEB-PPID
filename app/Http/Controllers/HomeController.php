<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $token = Http::get('http://128.199.68.132:8097/api/token')->json()['token'];

        // Endpoint berita Pemkab Semarang dengan autentikasi
      $response = Http::withHeaders([
    'Authorization' => 'Basic QEFkbWluITAzbmdhcmFuOkBTM200cjRuZ2s0YiE=',
])->withOptions([
    'verify' => false, // <--- Tambahkan ini
])->get('https://main.semarangkab.go.id/apiserasi/newsposts');



        // Endpoint PPID tanpa autentikasi
        // $responsePPID = Http::get('http://128.199.68.132:8097/api/berita/list');
        $responsePPID = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get('http://128.199.68.132:8097/api/berita/list');


        // Ambil berita highlight langsung dari API

        // Endpoint Slider tanpa autentikasi
        // $responseSlider = Http::get('http://128.199.68.132:8097/api/slider');
        $responseSlider = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get('http://128.199.68.132:8097/api/slider');

        $data = $response->json();
        $data_ppid = $responsePPID->json();
        $data_slider = $responseSlider->json();
        // Sort data berdasarkan kolom 'modified' (descending)
        usort($data_ppid, function ($a, $b) {
            return strtotime($b['modified'] ?? '1970-01-01') <=> strtotime($a['modified'] ?? '1970-01-01');
        });
       // Bagi 3  pertama untuk Pemkab dan 3 selanjutnya untuk PPID (dummy logic)
        $beritaPemkab = array_slice($data, 1, 3);
        $beritaPPID = array_slice($data_ppid, 0, 3);

        return view('home', compact('beritaPemkab', 'beritaPPID', 'data_slider'));
    }
}
