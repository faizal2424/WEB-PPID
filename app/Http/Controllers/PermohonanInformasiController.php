<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PermohonanInformasiController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->except('_token');

        // Simpan file upload jika ada
        $fileFields = ['ktp', 'surat_ketua']; // Nama input file
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store("uploads/{$field}", 'public');
            }
        }

        // Simpan data ke file JSON
        $fileName = 'permohonan_' . now()->format('Ymd_His') . '_' . Str::random(5) . '.json';
        Storage::disk('local')->put("permohonan_json/{$fileName}", json_encode($data, JSON_PRETTY_PRINT));

        return redirect()->back()->with('success', 'Permohonan berhasil dikirim!');
    }
}