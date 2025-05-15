<?php

use App\Http\Controllers\Profil\PPID\TugasWewenangPpidController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Profil\PPID\VisiMisiPpidController;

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