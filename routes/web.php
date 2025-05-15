<?php

use App\Http\Controllers\Profil\PPID\StrukturOrganisasiPpidController;
use App\Http\Controllers\Profil\PPID\TugasWewenangPpidController;
use App\Http\Controllers\Profil\PPID\VisiMisiPpidController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route untuk Beranda (gunakan controller agar lebih fleksibel)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route untuk Menu Profil
// Route untuk Sub Menu PPID
Route::get('/visi-misi-ppid', [VisiMisiPpidController::class, 'index'])->name('visi-misi-ppid');
Route::get('/tugas-wewenang-ppid', [TugasWewenangPpidController::class, 'index'])->name('tugas-wewenang-ppid');
Route::get('/struktur-organisasi-ppid', [StrukturOrganisasiPpidController::class, 'index'])->name('struktur-organisasi-ppid');