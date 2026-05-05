<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
class PageController extends Controller
{
    public function show($slug = 'home')
    {
        $beritaPPID = $this->getBeritaPPID();
	
        // Ubah slug menjadi format path view
        $view = str_replace('-', '_', $slug);
        $viewPath = 'pages.' . str_replace('/', '.', $view);

        $sopPpidList = [];
        if ($slug === 'standar-layanan/sop-ppid') {
            $baseUrl = config('api.base_url');
            $response = Http::get("$baseUrl/api/sop-ppid/list");
            if ($response->ok()) {
                $sopPpidList = $response->json()['data'] ?? [];
            }
        }

        // $statuses = $this->getStatuses();
        // Jika view tersedia, kirimkan juga data berita ke view
        if (view()->exists($viewPath)) {
            return view($viewPath, [
                'beritaPPID' => $beritaPPID,
                'sopPpidList' => $sopPpidList,
                // 'statuses' => $statuses,
            ]);
        }

        // Jika view tidak ditemukan
        abort(404, 'Halaman tidak ditemukan.');
    }

    private function getBeritaPPID(): array
    {
        $baseUrl = config('api.base_url');
        // Ambil token tamu (jika diperlukan untuk otentikasi)
        $token = $this->fetchToken();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/berita/list");

        if (!$response->ok()) return [];

        $berita = $response->json() ?? [];

        usort($berita, function ($a, $b) {
            return strtotime($b['modified'] ?? '1970-01-01') <=> strtotime($a['modified'] ?? '1970-01-01');
        });
	
        return $berita;
    }

    // app/Http/Controllers/PageController.php

    public function detail($slug)
    {
        $baseUrl = env('API_BASE_URL');
        // Ambil token tamu (jika diperlukan untuk otentikasi)
        $token = $this->fetchToken();

        // Ambil data berita list dari API eksternal
        $beritaListResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/berita/list");

        // Jika sukses ambil datanya, jika gagal set kosong
        $beritaPPID = $beritaListResponse->ok() ? ($beritaListResponse->json() ?? []) : [];
        // Sort data berdasarkan kolom 'modified' (descending)
        usort($beritaPPID, function ($a, $b) {
            return strtotime($b['modified'] ?? '1970-01-01') <=> strtotime($a['modified'] ?? '1970-01-01');
        });


        $judul = str_replace('-', ' ', $slug);

        // Panggil API
        $response = Http::withToken(config('api.token'))
            ->get(config('api.base_url') . '/api/informasi-publik');

        if (!$response->ok()) {
            abort(500, 'Gagal mengambil data dari API');
        }

        $items = $response->json('data');

        // Fungsi slugify lokal
        $slugify = fn($text) => strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($text)));

        // Cari item yang cocok berdasarkan slug
        // Contoh penggunaan:
        $found = $this->findBySlug($items, $slug, $slugify);

        if (!$found) {
            abort(404, 'Halaman detail tidak ditemukan');
        }

        return view('pages.detail', [
            'data' => $found,
            'slug' => $slug,
            'beritaPPID' => $beritaPPID,
        ]);
    }

    private function findBySlug(array $items, string $slug, callable $slugify)
    {
        foreach ($items as $item) {
            if ($slugify($item['judul'] ?? '') === $slug) {
                return $item;
            }

            if (!empty($item['children']) && is_array($item['children'])) {
                $found = $this->findBySlug($item['children'], $slug, $slugify);
                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }



    private function getStatuses()
    {
         $websites = [
            'https://laporanwarga.semarangkab.go.id/' => 'Laporan Warga',
            'https://jdih.semarangkab.go.id/' => 'JDIH',
            'https://ambarawa.semarangkab.go.id/' => 'Kecamatan Ambarawa',
            'https://ambarawa.semarangkab.go.id/' => 'Kecamatan asdf',
            'https://ambarawa.semasdfarangkab.go.id/' => 'Kecamatan asdfasdfa',
            'https://ambarawa.semarkajdfangkab.go.id/' => 'Kecamatan Ambasdfasfasdfarawa',
            'https://ambarawa.semarangasdfkab.go.id/' => 'Kecamatan Ambaasdarawa',
            'https://ambarawa.semaranasdfgkab.go.id/' => 'Kecamatan Ambaasdfwrawa',
            'https://ambarawa.semaranksjkgkab.go.id/' => 'Kecamatan Ambabvzzxrawa',
            'https://ambarawa.semarangjajakakkab.go.id/' => 'Kecamatan Ambaradfawa',
            'https://ambarawa.semarangaksjdfkasfdkab.go.id/' => 'Kecamatan Ambarzxcvzawa',
            'https://ambarawa.semaranaskdjfkasjdfkgkab.go.id/' => 'Kecamatan Ambaraks8uyawa',
        ];


        $urls = array_keys($websites);

        // Gunakan Http::pool() untuk concurrency
        $responses = Http::pool(fn ($pool) => array_map(
            fn ($url) => $pool->as($url)->timeout(5)->get($url),
            $urls
        ));

        $statuses = [];

        foreach ($websites as $url => $name) {
            $response = $responses[$url] ?? null;

            $statuses[] = [
                'name' => $name,
                'url' => $url,
                'status' => $response instanceof \Illuminate\Http\Client\Response && $response->successful() ? 'up' : 'down',
            ];
        }
        return $statuses;
    }


    public function getAgenda()
    {
        $baseUrl = env('API_BASE_URL');
        $token = $this->fetchToken();

        $agendaResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/agenda-kegiatan");

        $agendaKegiatan = $agendaResponse->ok() ? $agendaResponse->json() ?? [] : [];

        // Tambahkan slug dari judul
        foreach ($agendaKegiatan as &$item) {
            $item['slug'] = Str::slug($item['judul'], '-');
        }

        return view('agenda.index', compact('agendaKegiatan'));
    }

   public function agendaDetail($slug)
    {
        $baseUrl = env('API_BASE_URL');
        $token = $this->fetchToken();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/agenda-kegiatan");

        $agendaKegiatan = $response->ok() ? $response->json() : [];

        // Cari data sesuai slug
        $agenda = collect($agendaKegiatan)->firstWhere(fn ($item) => Str::slug($item['judul']) === $slug);
        // jika slug tidak dittemukan maka munculkan 404
         // Jika tidak ditemukan, abort 404
        if (!$agenda) {
            abort(404, 'Halaman tidak ditemukan.');
        }
        // Ambil 4 lainnya selain yang aktif
        $agendaLainnya = collect($agendaKegiatan)
            ->reject(fn ($item) => Str::slug($item['judul']) === $slug)
            ->take(4);

        return view('agenda.detail', compact('agenda', 'agendaLainnya'));
    }
    public function getBerita(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        $token = $this->fetchToken();

        $highlightResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/berita");

        if (!$highlightResponse->ok()) {
            return view('errors.berita-error');
        }

        $highlight = $highlightResponse->json()['data'][0] ?? null;

        // Ambil semua berita list
        $beritaListResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/berita/list");

        $beritaLain = $beritaListResponse->ok() ? $beritaListResponse->json() ?? [] : [];

        // Hilangkan highlight dari list
        if ($highlight) {
            $beritaLain = collect($beritaLain)->filter(function ($berita) use ($highlight) {
                return $berita['id'] !== $highlight['id'];
            })->values();
        } else {
            $beritaLain = collect($beritaLain);
        }

        // PAGINASI MANUAL
        $perPage = env('PAGINATION_BERITA', null);
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $beritaLain->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedBeritaLain = new LengthAwarePaginator(
            $currentItems,
            $beritaLain->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('berita.index', compact('highlight', 'paginatedBeritaLain'));
    }

    public function beritaDetail(Request $request, $slug)
    {
        $baseUrl = env('API_BASE_URL');
        // Ambil token tamu (kalau diperlukan untuk otentikasi)
        $token = $this->fetchToken();

        // Ambil semua berita langsung dari API (tanpa cache)
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/berita/list");

        if (!$response->ok()) {
            return view('errors.berita-error');
        }

        $beritaList = $response->ok() ? $response->json() ?? [] : [];

        // Temukan berita berdasarkan slug judul
        $berita = collect($beritaList)->first(function ($item) use ($slug) {
            return Str::slug($item['title']) === $slug;
        });

        if (!$berita) {
            abort(404, 'Berita tidak ditemukan.');
        }

        // Filter beritaList agar tidak menampilkan berita yang sedang dibaca
        $beritaList = collect($beritaList)->filter(function ($item) use ($berita) {
            return $item['id'] !== $berita['id'];
        })->values(); // reset index

        // PAGINASI MANUAL
        $perPage = env('PAGINATION_BERITA', null);
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $beritaList->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedBeritaLain = new LengthAwarePaginator(
            $currentItems,
            $beritaList->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );


        return view('berita.detail', compact('berita', 'paginatedBeritaLain'));
    }


    public function getDataOpd(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        // Caching respon 5 menit
        // $cacheKey = 'opd_api_cache_' . md5(json_encode($request->all()));
        // $cached = Cache::get($cacheKey);
        // if ($cached) {
        //     return $cached;
        // }

        $response = Http::get("$baseUrl/api/opd");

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
        $orderColumnIndex = $request->input('order.0.column');
        $orderDirection = $request->input('order.0.dir', 'asc');

        $columns = $request->input('columns');
        $orderByField = $columns[$orderColumnIndex]['data'] ?? null;

        if ($orderByField && in_array($orderByField, ['jenis_opd', 'nama_opd', 'alamat'])) {
            usort($data, function ($a, $b) use ($orderByField, $orderDirection) {
                $valueA = strtolower($a[$orderByField]);
                $valueB = strtolower($b[$orderByField]);
                return $orderDirection === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });
        }
        // Pagination
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $paginated = array_slice(array_values($data), $start, $length);

        $result = response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $paginated
        ]);

        // Cache::put($cacheKey, $result, now()->addMinutes(5));

        return $result;
    }

    public function getDataDIPinstansi(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        // Caching respon 5 menit
        // $cacheKey = 'dip_instansi_api_cache_' . md5(json_encode($request->all()));
        // $cached = Cache::get($cacheKey);
        // if ($cached) {
        //     return $cached;
        // }

        $response = Http::get("$baseUrl/api/daftar-informasi-publik-instansi");

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data'], 500);
        }

        $data = $response->json()['data'] ?? [];

        // Search filter
        if ($search = $request->input('search.value')) {
            $data = array_filter($data, function ($item) use ($search) {
                return stripos($item['kategori'], $search) !== false ||
                    stripos($item['sub_kategori'], $search) !== false ||
                    stripos($item['judul_informasi'], $search) !== false ||
                    stripos($item['ringkasan'], $search) !== false ||
                    stripos($item['pejabat_pengelola'], $search) !== false ||
                    stripos($item['penanggung_jawab'], $search) !== false ||
                    stripos($item['waktu_pembuatan'], $search) !== false ||
                    stripos($item['bentuk'], $search) !== false ||
                    stripos($item['jangka_waktu_simpan'], $search) !== false;
            });
        }

        // Sort (optional: enhance if needed)
        $orderColumnIndex = $request->input('order.0.column');
        $orderDirection = $request->input('order.0.dir', 'asc');

        $columns = $request->input('columns');
        $orderByField = $columns[$orderColumnIndex]['data'] ?? null;

        if ($orderByField && in_array($orderByField, ['kategori', 'sub_kategori', 'judul_informasi','ringkasan','pejabat_pengelola','penanggung_jawab','waktu_pembuatan','bentuk','jangka_waktu_simpan'])) {
            usort($data, function ($a, $b) use ($orderByField, $orderDirection) {
                $valueA = strtolower($a[$orderByField]);
                $valueB = strtolower($b[$orderByField]);
                return $orderDirection === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });
        }
        // Pagination
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $paginated = array_slice(array_values($data), $start, $length);

        $result = response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $paginated
        ]);

        // Cache::put($cacheKey, $result, now()->addMinutes(5));

        return $result;
    }

    public function getDataDIPopd(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        // Caching respon 5 menit
        // $cacheKey = 'dip_opd_api_cache_' . md5(json_encode($request->all()));
        // $cached = Cache::get($cacheKey);
        // if ($cached) {
        //     return $cached;
        // }

        $response = Http::get("$baseUrl/api/daftar-informasi-publik-opd");

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data'], 500);
        }

        $data = $response->json()['data'] ?? [];

        // Search filter
        if ($search = $request->input('search.value')) {
            $data = array_filter($data, function ($item) use ($search) {
                return stripos($item['nama_opd'], $search) !== false ||
                    stripos($item['nama_dokumen'], $search) !== false ||
                    stripos($item['tahun_pembuatan'], $search) !== false ||
                    stripos($item['tipe_file'], $search) !== false ||
                    stripos($item['ukuran_file'], $search) !== false;
            });
        }

        // Sort (optional: enhance if needed)
        $orderColumnIndex = $request->input('order.0.column');
        $orderDirection = $request->input('order.0.dir', 'asc');

        $columns = $request->input('columns');
        $orderByField = $columns[$orderColumnIndex]['data'] ?? null;

        if ($orderByField && in_array($orderByField, ['nama_opd', 'nama_dokumen', 'tahun_pembuatan','tipe_file','ukuran_file'])) {
            usort($data, function ($a, $b) use ($orderByField, $orderDirection) {
                $valueA = strtolower($a[$orderByField]);
                $valueB = strtolower($b[$orderByField]);
                return $orderDirection === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });
        }
        // Pagination
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $paginated = array_slice(array_values($data), $start, $length);

        $result = response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $paginated
        ]);

        // Cache::put($cacheKey, $result, now()->addMinutes(5));

        return $result;
    }

     public function getDataDocip(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        // Caching respon 5 menit
        // $cacheKey = 'docip_api_cache_' . md5(json_encode($request->all()));
        // $cached = Cache::get($cacheKey);
        // if ($cached) {
        //     return $cached;
        // }

        $response = Http::get("$baseUrl/api/dokumen-informasi-publik");

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data'], 500);
        }

        $data = $response->json()['data'] ?? [];

        // Search filter
        if ($search = $request->input('search.value')) {
            $data = array_filter($data, function ($item) use ($search) {
                return stripos($item['tanggal'], $search) !== false ||
                    stripos($item['kategori'], $search) !== false ||
                    stripos($item['nama_opd'], $search) !== false ||
                    stripos($item['judul'], $search) !== false ||
                    stripos($item['keterangan'], $search) !== false ||
                    stripos($item['tipe_dokumen'], $search) !== false ||
                    stripos($item['ukuran_file'], $search) !== false;
            });
        }

        // Sort (optional: enhance if needed)
        $orderColumnIndex = $request->input('order.0.column');
        $orderDirection = $request->input('order.0.dir', 'asc');

        $columns = $request->input('columns');
        $orderByField = $columns[$orderColumnIndex]['data'] ?? null;

        if ($orderByField && in_array($orderByField, ['tanggal', 'kategori', 'nama_opd','judul','keterangan','tipe_dokumen','ukuran_file'])) {
            usort($data, function ($a, $b) use ($orderByField, $orderDirection) {
                $valueA = strtolower($a[$orderByField]);
                $valueB = strtolower($b[$orderByField]);
                return $orderDirection === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });
        }
        // Pagination
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $paginated = array_slice(array_values($data), $start, $length);

        $result = response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $paginated
        ]);

        // Cache::put($cacheKey, $result, now()->addMinutes(5));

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

    private function fetchToken()
    {
        try {
            $baseUrl = env('API_BASE_URL');
            return Http::get("{$baseUrl}/api/token")->json()['token'];
        } catch (\Exception $e) {
            // Log error untuk debugging
            // logger()->warning('Gagal Fecth token / Periksa koneksi Anda : ' . $e->getMessage());
            // return [];
            return abort(500, 'Gagal mengambil data');

        }
    }

    public function getDataInformasiPublik(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        $kategori = $request->input('kategori'); // Ambil kategori dari query

        // Gunakan query builder Laravel untuk menggabungkan parameter dengan benar
        $query = [];
        if ($kategori) {
            $query['kategori'] = $kategori;
        }

        // Buat cache key berdasar permintaan
        // $cacheKey = 'informasi_publik_cache_' . md5(json_encode($request->all()));
        // if ($cached = Cache::get($cacheKey)) {
        //     return $cached;
        // }

        $response = Http::get("$baseUrl/api/informasi-publik", $query);

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data'], 500);
        }

        $data = $response->json()['data'] ?? [];

        // Optional: search
        if ($search = $request->input('search')) {
            $data = array_filter($data, function ($item) use ($search) {
                return stripos($item['judul'], $search) !== false ||
                    stripos($item['deskripsi'], $search) !== false;
            });
            $data = array_values($data);
        }

        // Optional: pagination
        $page = max(1, (int) $request->input('page', 1));
        $limit = max(1, (int) $request->input('limit', 1000));
        $offset = ($page - 1) * $limit;
        $paginated = array_slice($data, $offset, $limit);

        // Simpan ke cache
        $result = response()->json([
            'value' => 1,
            'message' => 'success',
            'total' => count($data),
            'page' => $page,
            'limit' => $limit,
            'data' => $paginated
        ]);

        // Cache::put($cacheKey, $result, now()->addMinutes(5));
        return $result;
    }

    public function showInformasiKategori($kategori)
    {
        // Pastikan slug sesuai dengan kategori valid
        $kategoriMap = [
            'berkala' => 'Berkala',
            'serta-merta' => 'Serta Merta',
            'setiap-saat' => 'Setiap Saat',
            'dikecualikan' => 'Dikecualikan',
        ];

        if (!array_key_exists($kategori, $kategoriMap)) {
            abort(404);
        }

        $kategoriNama = $kategoriMap[$kategori]; // Untuk judul di view
        return view('pages.informasi_publik.kategori', compact('kategoriNama', 'kategori'));
    }


    public function getDataLaporanPpid(Request $request)
    {
        $baseUrl = env('API_BASE_URL');

        // Buat cache key unik berdasarkan parameter permintaan
        // $cacheKey = 'laporan_ppid_api_cache_' . md5(json_encode($request->all()));
        // $cached = Cache::get($cacheKey);
        // if ($cached) {
        //     return $cached;
        // }

        $response = Http::get("$baseUrl/api/laporan-ppid?kategori=laporan");

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data'], 500);
        }

        $data = $response->json()['data'] ?? [];

        // Ambil parameter untuk pagination dari DataTables
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $draw = intval($request->input('draw', 1));

        // Potong data untuk pagination
        $paginated = array_slice($data, $start, $length);

        // Format sesuai DataTables
        $result = response()->json([
            'draw' => $draw,
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $paginated
        ]);

        // Cache hasil selama 5 menit
        // Cache::put($cacheKey, $result, now()->addMinutes(5));

        return $result;
    }

    public function getDataSurveyPpid(Request $request)
    {
        $baseUrl = env('API_BASE_URL');

        // Buat cache key unik berdasarkan parameter permintaan
        // $cacheKey = 'survey_ppid_api_cache_' . md5(json_encode($request->all()));
        // $cached = Cache::get($cacheKey);
        // if ($cached) {
        //     return $cached;
        // }

        $response = Http::get("$baseUrl/api/laporan-ppid?kategori=survey");

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data'], 500);
        }

        $data = $response->json()['data'] ?? [];

        // Ambil parameter untuk pagination dari DataTables
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $draw = intval($request->input('draw', 1));

        // Potong data untuk pagination
        $paginated = array_slice($data, $start, $length);

        // Format sesuai DataTables
        $result = response()->json([
            'draw' => $draw,
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $paginated
        ]);

        // Cache hasil selama 5 menit
        // Cache::put($cacheKey, $result, now()->addMinutes(5));

        return $result;
    }


    public function getSearchData(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        $search = $request->input('q');

        // Validasi minimal input 2 huruf
        if (strlen($search) < 2) {
            return response()->json(['data' => []]);
        }

        // Endpoint Yii2: /api/search-webpages?q=...
        $response = Http::get("$baseUrl/api/search-webpages", [
            'q' => $search
        ]);

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data dari API'], 500);
        }

        $data = $response->json();

        return response()->json([
            'data' => collect($data)->map(function ($item) {
                return [
                    'judul' => $item['judul'] ?? '',
                    'url' => $item['url'] ?? '#',
                    'type' => $item['type'] ?? 'Informasi Publik',
                    'opd' => $item['opd'] ?? '',
                ];
            })->toArray()
        ]);
    }

    public function getVisitorData(Request $request)
    {
        $baseUrl = env('API_BASE_URL');
        $month = date('Y-m'); // Contoh: 2025-06

        $response = Http::get("$baseUrl/api/visitor-stats", [
            'month' => $month
        ]);

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data visitor'], 500);
        }

        return response()->json([
            'data' => $response->json()
        ]);
    }

    public function getVisitorCount()
    {
        $baseUrl = env('API_BASE_URL');
        $month = date('Y-m');

        $response = Http::get("$baseUrl/api/visitor-stats", [
            'month' => $month,
            'count' => 1,
            'type' => 'Frontend'
        ]);

        if (!$response->ok()) {
            return response()->json(['count' => 0, 'error' => 'Gagal ambil count'], 500);
        }

        return response()->json([
            'count' => $response->json()['count'] ?? 0
        ]);
    }

    public function sendVisitorData(Request $request)
    {
        $baseUrl = env('API_BASE_URL');

        // Ambil data yang dibutuhkan
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();
        $type = 'Frontend'; // Bisa diubah sesuai kebutuhan atau logika

        $response = Http::asForm()->post("$baseUrl/api/visitor-stats", [
            'url' => $request->input('url'),
            'referer' => $request->input('referer'),
            'userIP' => $ipAddress,
            'userAgent' => $userAgent,
            'userType' => $type,
        ]);

        if (!$response->ok()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim data ke API visitor',
                'error' => $response->body(),
            ], $response->status());
        }

        return response()->json($response->json());
    }
    public function getDataStatistikLayanan(Request $request)
    {
        $baseUrl = env('API_BASE_URL');

        $response = Http::get("$baseUrl/api/webpages-statistik/chart-data");

        if (!$response->ok()) {
            return response()->json(['data' => [], 'error' => 'Gagal mengambil data statistik'], 500);
        }

        return response()->json([
            'data' => $response->json()
        ]);
    }


}
