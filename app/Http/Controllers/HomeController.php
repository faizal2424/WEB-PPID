<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Basic QEFkbWluITAzbmdhcmFuOkBTM200cjRuZ2s0YiE=',
        ])->get('https://main.semarangkab.go.id/apiserasi/newsposts');


        // Endpoint PPID tanpa autentikasi
        $responsePPID = Http::get('http://128.199.68.132:8097/api/berita/list');

        $data = $response->json();
        $data_ppid = $responsePPID->json();

       // Bagi 3  pertama untuk Pemkab dan 3 selanjutnya untuk PPID (dummy logic)
        $beritaPemkab = array_slice($data, 1, 3);
        $beritaPPID = array_slice($data_ppid, 0, 3);

        return view('home', compact('beritaPemkab', 'beritaPPID'));
    }
}
