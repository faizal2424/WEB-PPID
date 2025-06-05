<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\PageController;
use App\Http\Middleware\GuestTokenMiddleware;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\KeberatanController;
use App\Http\Controllers\PermohonanInformasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
// routes/web.php

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session()->put('locale', $locale);
    }
    return back();
});


// dengan token tamu
Route::get('/token', [PageController::class, 'getGuestToken']);

// route untuk menampilkan file preview dip OPD
Route::get('/preview-file/{type}/{uuid}', function ($type,$uuid) {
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

    // Validasi konten file
    if (empty($data['file_core'])) {
        abort(404, 'Konten file tidak tersedia');
    }
    // Decode base64 content
    $fileBinary = base64_decode($data['file_core']);
    $nama_file = $data['nama_dokumen'] ?? $data['judul'] ?? 'file';
    // Siapkan nama file dan tipe MIME
    $mime = $data['file_mime'] ?? 'application/octet-stream';
    $ext = $data['file_extension'] ?? 'pdf';
    $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $nama_file ?? 'file') . '.' . $ext;

    return Response::make($fileBinary, 200, [
        'Content-Type' => $mime,
        'Content-Disposition' => 'inline; filename="' . $filename . '"',
        'Content-Transfer-Encoding' => 'binary',
        'Content-Length' => strlen($fileBinary),
    ]);
});

// Route untuk API data OPD
Route::get('/data/opd', [PageController::class, 'getDataOpd'])
    ->middleware(GuestTokenMiddleware::class)
    ->name('opd.data');
// Route untuk API data dip instansi
Route::get('/data/dip-instansi', [PageController::class, 'getDataDIPinstansi'])
    ->middleware(GuestTokenMiddleware::class)
    ->name('dipinstansi.data');
// Route untuk API data dip OPD
Route::get('/data/dip-opd', [PageController::class, 'getDataDIPopd'])
->middleware(GuestTokenMiddleware::class)
->name('dipopd.data');
// Route untuk API data dokumen informasi publik
Route::get('/data/docip', [PageController::class, 'getDataDocip'])
->middleware(GuestTokenMiddleware::class)
->name('docip.data');

// Route untuk halaman informasi publik berdasarkan kategori
Route::get('/informasi-publik/{kategori}', [PageController::class, 'showInformasiKategori'])
    ->name('informasipublik.kategori');

// Route untuk API data  informasi publik
Route::get('/data/informasi-publik', [PageController::class, 'getDataInformasiPublik'])
->middleware(GuestTokenMiddleware::class)
->name('informasipublik.data');

// Route untuk API data  informasi publik
Route::get('/data/laporan-ppid', [PageController::class, 'getDataLaporanPpid'])
->middleware(GuestTokenMiddleware::class)
->name('laporanppid.data');

// Route untuk API data  informasi publik
Route::get('/data/survey-ppid', [PageController::class, 'getDataSurveyPpid'])
->middleware(GuestTokenMiddleware::class)
->name('surveyppid.data');

// Route untuk Beranda (gunakan controller agar lebih fleksibel)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route spesifik untuk halaman berita
Route::get('/berita', [PageController::class, 'getBerita'])->name('berita.index');
Route::get('/berita/{slug}', [PageController::class, 'beritaDetail'])->name('berita.show');


// ✅ Route untuk permohonan
Route::post('/permohonan', [PermohonanInformasiController::class, 'store'])->name('permohonan.store');

// ✅ Route untuk simpan keberatan
Route::post('/keberatan/simpan', [KeberatanController::class, 'simpan'])->name('keberatan.simpan');
// Route khusus untuk halaman detail berdasarkan slug
Route::get('/detail/{slug}', [PageController::class, 'detail'])->name('detail.show');

// Route dinamis untuk semua halaman
// Route::get('/{slug?}', [PageController::class, 'show'])->where('slug', '.*');
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '^(?!api|keberatan|permohonan).*$');
