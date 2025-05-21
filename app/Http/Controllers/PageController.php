<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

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

}
