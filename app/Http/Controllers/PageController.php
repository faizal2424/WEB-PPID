<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;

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
        $response = Http::get('http://128.199.68.132:8097/api/opd');

        if (!$response->successful()) {
            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'Gagal mengambil data dari API.',
            ]);
        }

        $data = collect($response->json()['data'] ?? []);

        // Search filter
        if ($search = $request->input('search.value')) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item['nama_opd'], $search) !== false ||
                    stripos($item['jenis_opd'], $search) !== false;
            });
        }

        // Sorting
        $orderColumnIndex = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir', 'asc');
        $columns = $request->input('columns');
        $orderColumn = $columns[$orderColumnIndex]['data'] ?? 'nama_opd';

        $data = $orderDir === 'desc'
            ? $data->sortByDesc($orderColumn)
            : $data->sortBy($orderColumn);

        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $recordsFiltered = $data->count();
        $paginated = $data->slice($start, $length)->values();

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $recordsFiltered,
            'recordsFiltered' => $recordsFiltered,
            'data' => $paginated->all(),
        ]);
    }


}
