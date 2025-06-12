<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index(Request $request)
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

        // Kirim log ke API
        $this->logVisitorToApi($request);
        $visitorCount = $this->getVisitorCount();

        return view('home', compact('beritaPemkab', 'beritaPPID', 'data_slider', 'visitorCount'));
    }

    protected function logVisitorToApi(Request $request)
    {
        try {
            Http::withoutVerifying() // jika SSL self-signed
                ->asForm()
                ->post(env('API_BASE_URL') . '/api/visitor-stats', [
                    'userIP' => $request->ip(),
                    'userAgent' => $request->userAgent(),
                    'userType' => 'Frontend',
                    'url' => $request->fullUrl(),
                    'referer' => $request->headers->get('referer'),
                ]);
        } catch (\Exception $e) {
            logger()->warning('Failed to log visitor: ' . $e->getMessage());
        }
    }
    protected function getVisitorCount()
    {
        try {
            $baseUrl = env('API_BASE_URL');

            $month = date('Y-m');

            $response = Http::get("$baseUrl/api/visitor-stats", [
                'month' => $month,
                'count' => 1,
                'type' => 'Frontend'
            ]);

            if ($response->ok()) {
                return (int) ($response->json()['count'] ?? 0);
            }
        } catch (\Exception $e) {
            logger()->error('Gagal ambil visitor count: ' . $e->getMessage());
        }

        return 0;
    }
}


