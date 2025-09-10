<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $beritaPemkab = array_slice($this->fetchBeritaPemkab(), 1, 4);
        $beritaPPID   = array_slice($this->fetchBeritaPPID(), 0, 4);
        $data_slider  = $this->fetchSlider();
        $agendaKegiatan = array_slice($this->fetchAgenda(), 0, 4);

	($data_slider);
        $this->logVisitorToApi($request);
        $visitorCount = $this->getVisitorCount();

        // Kirim log ke API
        $this->logVisitorToApi($request);
        $visitorCount = $this->getVisitorCount();

        return view('home', compact('beritaPemkab', 'beritaPPID', 'data_slider', 'visitorCount', 'agendaKegiatan'));
    }

    private function fetchToken()
    {
        try {
        $baseUrl = env('API_BASE_URL');
        return Http::get("{$baseUrl}/api/token")->json()['token'];
        } catch (\Exception $e) {
            // Log error untuk debugging
            return abort(500, 'Gagal mengambil data');

        }
    }

    private function fetchBeritaPemkab()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic QEFkbWluITAzbmdhcmFuOkBTM200cjRuZ2s0YiE=',
            ])->withOptions([
                'verify' => false,
            ])->get('https://main.semarangkab.go.id/apiserasi/newsposts');

            if ($response->successful()) {
                return $response->json();
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Endpoint mengembalikan status tidak berhasil',
                'code'    => $response->status(),
            ], $response->status());
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengambil data',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }


    private function fetchBeritaPPID()
    {
        try {
            $token = $this->fetchToken();
            return Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get(env('API_BASE_URL') . '/api/berita/list')->json();
        }
        catch (\Exception $e) {
            // Log error untuk debugging
            return abort(500, 'Gagal mengambil data');

        }
    }

    private function fetchAgenda()
    {
        try {
            $token = $this->fetchToken();
            return Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get(env('API_BASE_URL') . '/api/agenda-kegiatan')->json();
        } catch (\Exception $e) {
            // Log error untuk debugging
            return abort(500, 'Gagal mengambil data');

        }
    }

    private function fetchSlider()
    {
        try {
            $token = $this->fetchToken();
            return Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get(env('API_BASE_URL') . '/api/slider')->json();
        }
        catch (\Exception $e) {
            // Log error untuk debugging
            // logger()->warning('Gagal fetch Slider : ' . $e->getMessage());
            // return [];
            return abort(500, 'Gagal mengambil data');
        }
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

    public function showThumbnail(Request $request)
    {
        $path = $request->query('path');

        if (!$path) {
            abort(404, 'Path tidak ditemukan');
        }

        // URL lengkap ke Yii2 (ubah sesuai domain/server-mu)
        $fileUrl = env('API_BASE_URL') . '/' . ltrim($path);

        try {
            $response = Http::withOptions(['verify' => false])->get($fileUrl);

            if ($response->successful()) {
                return response($response->body(), 200)
                    ->header('Content-Type', $response->header('Content-Type'));
            }
        } catch (\Exception $e) {
            return abort(404, 'Gagal mengambil thumbnail');
        }

        return abort(404, 'Thumbnail tidak ditemukan');
    }
}


