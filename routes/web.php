<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\KeberatanController;
use App\Http\Controllers\PermohonanInformasiController;
use App\Http\Middleware\GuestTokenMiddleware;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ✅ Route untuk mengubah bahasa
Route::get('/set-language/{lang}', function ($lang) {
    Log::info("Route setLanguage dipanggil dengan: $lang");

    if (in_array($lang, ['id', 'en'])) {
        session(['locale' => $lang]);
        Session::save();
        Log::info("Locale diset ke: $lang");

        // Debug: Lihat semua session
        $sessionId = Session::getId();
        $dbSession = DB::table('sessions')->where('id', $sessionId)->first();
        Log::info("Session ID: $sessionId");
        Log::info("Isi di DB: " . json_encode($dbSession));
    }

    return redirect()->back();
});

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route token tamu
Route::get('/token', [PageController::class, 'getGuestToken']);

// Preview file OPD
Route::get('/preview-file/{type}/{uuid}', function ($type, $uuid) {
    $baseUrl = config('api.base_url');
    $token = config('api.token');

    if (!$uuid) {
        abort(400, 'Parameter id (UUID) tidak ditemukan.');
    }

    $response = Http::withToken($token)->get("{$baseUrl}/api/{$type}/detail", [
        'uuid' => $uuid
    ]);

    if (!$response->ok() || $response->json('value') != 1) {
        abort(404, 'File tidak ditemukan');
    }

    $data = $response->json('data');

    if (empty($data['file_core'])) {
        abort(404, 'Konten file tidak tersedia');
    }

    $fileBinary = base64_decode($data['file_core']);
    $nama_file = $data['nama_dokumen'] ?? $data['judul'] ?? 'file';
    $mime = $data['file_mime'] ?? 'application/octet-stream';
    $ext = $data['file_extension'] ?? 'pdf';
    $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $nama_file) . '.' . $ext;

    return Response::make($fileBinary, 200, [
        'Content-Type' => $mime,
        'Content-Disposition' => 'inline; filename="' . $filename . '"',
        'Content-Transfer-Encoding' => 'binary',
        'Content-Length' => strlen($fileBinary),
    ]);
});

// Data API (gunakan middleware token tamu)
Route::middleware(GuestTokenMiddleware::class)->group(function () {
    Route::get('/data/opd', [PageController::class, 'getDataOpd'])->name('opd.data');
    Route::get('/data/dip-instansi', [PageController::class, 'getDataDIPinstansi'])->name('dipinstansi.data');
    Route::get('/data/dip-opd', [PageController::class, 'getDataDIPopd'])->name('dipopd.data');
    Route::get('/data/docip', [PageController::class, 'getDataDocip'])->name('docip.data');
    Route::get('/data/informasi-publik', [PageController::class, 'getDataInformasiPublik'])->name('informasipublik.data');
});

Route::get('/data/search', [PageController::class, 'getSearchData'])
->middleware(GuestTokenMiddleware::class)
->name('search.data');

Route::get('/data/visitor', [PageController::class, 'getVisitorData'])
->middleware(GuestTokenMiddleware::class)
->name('visitor.data');


Route::get('/data/visitor-count', [PageController::class, 'getVisitorCount'])
    ->middleware(GuestTokenMiddleware::class)
    ->name('visitor.count');

// Route untuk API data  informasi publik
Route::get('/data/informasi-publik', [PageController::class, 'getDataInformasiPublik'])
->middleware(GuestTokenMiddleware::class)
->name('informasipublik.data');

Route::get('/data/laporan-ppid', [PageController::class, 'getDataLaporanPpid'])
->middleware(GuestTokenMiddleware::class)
->name('laporanppid.data');

Route::get('/data/statistk-layanan', [PageController::class, 'getDataStatistikLayanan'])
->middleware(GuestTokenMiddleware::class)
->name('statistiklayanan.data');

Route::get('/data/survey-ppid', [PageController::class, 'getDataSurveyPpid'])
->middleware(GuestTokenMiddleware::class)
->name('surveyppid.data');

// Route untuk Beranda (gunakan controller agar lebih fleksibel)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/preview/thumbnail', [HomeController::class, 'showThumbnail'])->name('preview.thumbnail');

// Halaman berita
Route::get('/berita', [PageController::class, 'getBerita'])->name('berita.index');
Route::get('/berita/{slug}', [PageController::class, 'beritaDetail'])->name('berita.show');

// halaman Agenda Kegiatan
Route::get('/agenda-kegiatan', [PageController::class, 'getAgenda'])->name('agenda.index');
Route::get('/agenda-kegiatan/{slug}', [PageController::class, 'agendaDetail'])->name('agenda.show');

// permohonan simpan
Route::post('/permohonan/store', [PermohonanInformasiController::class, 'store'])->name('permohonan.store');

// Tampilkan form
Route::get('/cek-status-permohonan', [PermohonanInformasiController::class, 'formStatus'])->name('cek-status.form');

// Submit form (POST)
Route::post('/cek-status-permohonan', [PermohonanInformasiController::class, 'checkStatus'])->name('cek-status.submit');


Route::post('/keberatan/store', [KeberatanController::class, 'store'])->name('keberatan.submit');

Route::post('/keberatan/cek-permohonan', [KeberatanController::class, 'cekPermohonan'])->name('keberatan.cek');

// Tampilkan form
Route::get('/cek-status-pengajuan-keberatan', [KeberatanController::class, 'formKeberatan'])->name('cek-keberatan.form');

// Submit form (POST)
Route::post('/cek-status-pengajuan-keberatan', [KeberatanController::class, 'checkKeberatan'])->name('cek-keberatan.submit');

// Detail halaman
Route::get('/detail/{slug}', [PageController::class, 'detail'])->name('detail.show');

// Route untuk halaman informasi publik berdasarkan kategori
Route::get('/informasi-publik/{kategori}', [PageController::class, 'showInformasiKategori'])
    ->name('informasipublik.kategori');

// Route dinamis terakhir
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '^(?!api|keberatan|permohonan|cek-status-permohonan|cek-status-pengajuan-keberatan|cek-status-permohonan/.*).*$');
