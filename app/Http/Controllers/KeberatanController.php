<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeberatanController extends Controller
{
    public function simpan(Request $request)
    {
        // Untuk debug: cek data yang masuk
        // dd($request->all());

        $data = [
            'kode_permohonan' => $request->kode_permohonan,
            'nik' => $request->nik,
            'alasan_keberatan' => $request->input('alasan_keberatan', []),
            'dikuasakan' => $request->input('dikuasakan') == '1', // CEK NILAI STRING "1"
            'kronologi' => $request->kronologi,
            'surat_keberatan' => null,
        ];

        // Upload surat keberatan (jika ada)
        if ($request->hasFile('surat_keberatan')) {
            $data['surat_keberatan'] = $request->file('surat_keberatan')->store('keberatan/surat', 'public');
        }

        // Jika dikuasakan, isi data kuasa (upload file tidak wajib)
        if ($data['dikuasakan']) {
            $data['kuasa'] = [
                'nama_kuasa' => $request->nama_kuasa,
                'alamat_kuasa' => $request->alamat_kuasa,
                'telepon_kuasa' => $request->telepon_kuasa,
                'identitas_kuasa' => null,
                'surat_kuasa' => null,
            ];

            // Simpan file jika ada
            if ($request->hasFile('identitas_kuasa')) {
                $data['kuasa']['identitas_kuasa'] = $request->file('identitas_kuasa')->store('keberatan/kuasa/identitas', 'public');
            }

            if ($request->hasFile('surat_kuasa')) {
                $data['kuasa']['surat_kuasa'] = $request->file('surat_kuasa')->store('keberatan/kuasa/surat', 'public');
            }
        }

        // Simpan sebagai file JSON di storage/app/keberatan/
        $filename = 'keberatan_' . now()->format('Ymd_His') . '.json';
        Storage::disk('local')->put('keberatan/' . $filename, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return redirect()->back()->with('success', 'Pengajuan keberatan berhasil disimpan.');
    }
}
