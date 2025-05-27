<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $baseUrl = env('API_BASE_URL');

        $token = Http::get("{$baseUrl}/api/token")->json()['token'];

        // Endpoint berita Pemkab Semarang dengan autentikasi
      $response = Http::withHeaders([
    'Authorization' => 'Basic QEFkbWluITAzbmdhcmFuOkBTM200cjRuZ2s0YiE=',
])->withOptions([
    'verify' => false, // <--- Tambahkan ini
])->get('https://main.semarangkab.go.id/apiserasi/newsposts');


        // Endpoint PPID
        $responsePPID = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("{$baseUrl}/api/berita/list");

        // Endpoint Slider
        $responseSlider = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("{$baseUrl}/api/slider");

        $data = $response->json();
        $data_ppid = $responsePPID->json();
        $data_slider = $responseSlider->json();

        // Sort berdasarkan kolom 'modified' (descending)
        usort($data_ppid, function ($a, $b) {
            return strtotime($b['modified'] ?? '1970-01-01') <=> strtotime($a['modified'] ?? '1970-01-01');
        });

        // 3 berita Pemkab dan 3 berita PPID
        $beritaPemkab = array_slice($data, 1, 4);
        $beritaPPID = array_slice($data_ppid, 0, 4);

        return view('home', compact('beritaPemkab', 'beritaPPID', 'data_slider'));
    }
}


