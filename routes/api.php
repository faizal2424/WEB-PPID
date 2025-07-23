<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PermohonanInformasiController;
use App\Http\Middleware\GuestTokenMiddleware;
use App\Http\Controllers\ChatbotProxyController;

Route::post('/proxy/chat', [ChatbotProxyController::class, 'proxyChat']);
Route::post('/visitor', [PageController::class, 'sendVisitorData'])
    ->middleware(GuestTokenMiddleware::class) // atau nama middleware-mu
    ->name('visitor.data');


