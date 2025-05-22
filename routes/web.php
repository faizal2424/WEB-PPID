<?php

use App\Http\Controllers\Profil\Pemkab\BupatiPemkabController;
use App\Http\Controllers\Profil\Pemkab\DaftarOpdPemkabController;
use App\Http\Controllers\Profil\Pemkab\LambangDaerahPemkabController;
use App\Http\Controllers\Profil\Pemkab\SejarahPemkabController;
use App\Http\Controllers\Profil\Pemkab\VisiMisiPemkabController;
use App\Http\Controllers\Profil\Pemkab\WakilBupatiPemkabController;
use App\Http\Controllers\Profil\PPID\StrukturOrganisasiPpidController;
use App\Http\Controllers\Profil\PPID\TugasWewenangPpidController;
use App\Http\Controllers\Profil\PPID\VisiMisiPpidController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StandarLayanan\KanalLayananInformasiController;
use App\Http\Controllers\StandarLayanan\ProsedurPenangananSengketaController;
use App\Http\Controllers\StandarLayanan\ProsedurPengajuanKeberatanController;
use App\Http\Controllers\StandarLayanan\ProsedurPenyelesaianSengketaController;
use App\Http\Controllers\StandarLayanan\ProsedurPermohonanInformasiController;
use App\Http\Controllers\StandarLayanan\SopPpidController;
use App\Http\Controllers\StandarLayanan\WaktuBiayaLayananController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\PageController;
use App\Http\Middleware\GuestTokenMiddleware;
use Illuminate\Support\Facades\Response;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
// Halaman default (beranda)
// Route::get('/', [PageController::class, 'show'])->name('home');

Route::get('/preview-file/{uuid}', function ($uuid) {
    $response = Http::get("http://128.199.68.132:8097/api/daftar-informasi-publik-opd/detail", [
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

    // Siapkan nama file dan tipe MIME
    $mime = $data['file_mime'] ?? 'application/octet-stream';
    $ext = $data['file_extension'] ?? 'pdf';
    $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $data['nama_dokumen'] ?? 'file') . '.' . $ext;

    return Response::make($fileBinary, 200, [
        'Content-Type' => $mime,
        'Content-Disposition' => 'inline; filename="' . $filename . '"',
        'Content-Transfer-Encoding' => 'binary',
        'Content-Length' => strlen($fileBinary),
    ]);
});


// Route untuk Beranda (gunakan controller agar lebih fleksibel)
Route::get('/', [HomeController::class, 'index'])->name('home');
// dengan token tamu
Route::get('/token', [PageController::class, 'getGuestToken']);
// // Route untuk API data OPD
Route::get('/data/opd', [PageController::class, 'getDataOpd'])
    ->middleware(GuestTokenMiddleware::class)
    ->name('opd.data');

Route::get('/data/dip-instansi', [PageController::class, 'getDataDIPinstansi'])
    ->middleware(GuestTokenMiddleware::class)
    ->name('dipinstansi.data');

Route::get('/data/dip-opd', [PageController::class, 'getDataDIPopd'])
->middleware(GuestTokenMiddleware::class)
->name('dipopd.data');

// Route dinamis untuk semua halaman
Route::get('/{slug?}', [PageController::class, 'show'])->where('slug', '.*');



// Route untuk Menu Profil
// Route untuk Sub Menu Pemkab
// Route::get('/visi-misi-pemkab', [VisiMisiPemkabController::class, 'index'])->name('visi-misi-pemkab');
// Route::get('/sejarah-pemkab', [SejarahPemkabController::class, 'index'])->name('sejarah-pemkab');
// Route::get('/lambang-daerah-pemkab', [LambangDaerahPemkabController::class, 'index'])->name('lambang-daerah-pemkab');
// Route::get('/daftar-opd-pemkab', [DaftarOpdPemkabController::class, 'index'])->name('daftar-opd-pemkab');
// Route::get('/bupati-pemkab', [BupatiPemkabController::class, 'index'])->name('bupati-pemkab');
// Route::get('/wakil-bupati-pemkab', [WakilBupatiPemkabController::class, 'index'])->name('wakil-bupati-pemkab');

// // Route untuk Sub Menu PPID
// Route::get('/visi-misi-ppid', [VisiMisiPpidController::class, 'index'])->name('visi-misi-ppid');
// Route::get('/tugas-wewenang-ppid', [TugasWewenangPpidController::class, 'index'])->name('tugas-wewenang-ppid');
// Route::get('/struktur-organisasi-ppid', [StrukturOrganisasiPpidController::class, 'index'])->name('struktur-organisasi-ppid');


// // Route untuk Menu Standar Layanan
// Route::get('/prosedur-permohonan-informasi', [ProsedurPermohonanInformasiController::class, 'index'])->name('prosedur-permohonan-informasi');
// Route::get('/prosedur-pengajuan-keberatan', [ProsedurPengajuanKeberatanController::class, 'index'])->name('prosedur-pengajuan-keberatan');
// Route::get('/prosedur-penyelesaian-sengketa', [ProsedurPenyelesaianSengketaController::class, 'index'])->name('prosedur-penyelesaian-sengketa');
// Route::get('/prosedur-penanganan-sengketa', [ProsedurPenangananSengketaController::class, 'index'])->name('prosedur-penanganan-sengketa');
// Route::get('/sop-ppid', [SopPpidController::class, 'index'])->name('sop-ppid');
// Route::get('/kanal-layanan-informasi', [KanalLayananInformasiController::class, 'index'])->name('kanal-layanan-informasi');
// Route::get('/waktu-biaya-layanan', [WaktuBiayaLayananController::class, 'index'])->name('waktu-biaya-layanan');
