<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PageController extends Controller
{
    public function show($slug = 'home')
    {
        $view = str_replace('-', '_', $slug);

        // Cek jika subfolder
        $viewPath = 'pages.' . str_replace('/', '.', $view);

        if (view()->exists($viewPath)) {
            return view($viewPath);
        }

        abort(404, 'Halaman tidak ditemukan.');
    }

    public function getDataOpd(Request $request)
    {
        // Caching respon 5 menit
        $cacheKey = 'opd_api_cache_' . md5(json_encode($request->all()));
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        $response = Http::get('http://128.199.68.132:8097/api/opd');

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data'], 500);
        }

        $data = $response->json()['data'] ?? [];

        // Search filter
        if ($search = $request->input('search.value')) {
            $data = array_filter($data, function ($item) use ($search) {
                return stripos($item['nama_opd'], $search) !== false ||
                    stripos($item['jenis_opd'], $search) !== false ||
                    stripos($item['alamat'], $search) !== false;
            });
        }

        // Sort (optional: enhance if needed)
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $paginated = array_slice(array_values($data), $start, $length);

        $result = response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $paginated
        ]);

        Cache::put($cacheKey, $result, now()->addMinutes(5));

        return $result;
    }

    public function getGuestToken()
    {
        $key = env('TOKEN_SECRET_KEY', 'default_key');
        $timeSlot = floor(time() / 300);
        $token = hash_hmac('sha256', $timeSlot, $key);

        return response()->json([
            'token' => $token,
            'expired_in' => (300 - (time() % 300)) . ' detik'
        ]);
    }


}
