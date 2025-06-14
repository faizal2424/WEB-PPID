<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class PermohonanInformasiController extends Controller
{
   public function store(Request $request)
    {
        // Validasi umum
        $request->validate([
            'kategori_permintaan' => 'required',
            'nik' => 'required|string',
            'alamat' => 'required|string',
            'email' => 'required|email',
            'telepon' => 'required|string',
            'pekerjaan' => 'required|string',
            'rincian_informasi' => 'required|string',
            'tujuan_penggunaan' => 'required|string',
            'cara_memperoleh' => 'required|string',
            'cara_mendapatkan' => 'required|string',
            'salinan_informasi' => 'required',
            'ktp_pribadi' => 'required|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $kategori = $request->kategori_permintaan;

        // Validasi khusus per kategori
        if ($kategori === 'perorangan') {
            $request->validate([
                'nama_lengkap' => 'required|string',
                'jenis_kelamin' => 'required|string',
            ]);
        } elseif ($kategori === 'lembaga') {
            $request->validate([
                'nama_lembaga' => 'required|string',
                'akta_notaris' => 'required|file|mimes:jpg,png,pdf|max:2048',
            ]);
        } elseif ($kategori === 'kelompok') {
            $request->validate([
                'nama_kelompok' => 'required|string',
                'surat_kuasa' => 'required|file|mimes:jpg,png,pdf|max:2048',
            ]);
        }

        // Data dasar
        $postData = [
            'kategori_permintaan' => $kategori,
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'pekerjaan' => $request->pekerjaan,
            'rincian_informasi' => $request->rincian_informasi,
            'tujuan_penggunaan' => $request->tujuan_penggunaan,
            'cara_memperoleh' => $request->cara_memperoleh,
            'cara_mendapatkan' => $request->cara_mendapatkan,
            'salinan_informasi' => $request->salinan_informasi,
        ];

        if ($kategori === 'perorangan') {
            $postData['nama_lengkap'] = $request->nama_lengkap;
            $postData['jenis_kelamin'] = $request->jenis_kelamin;
        } elseif ($kategori === 'lembaga') {
            $postData['nama_lembaga'] = $request->nama_lembaga;
        } elseif ($kategori === 'kelompok') {
            $postData['nama_kelompok'] = $request->nama_kelompok;
        }

        // Mulai chaining attach
        $http = Http::asMultipart();

        // Attach KTP
        $ktp = $request->file('ktp_pribadi');
        $http->attach('ktp_pribadi', file_get_contents($ktp->getRealPath()), $ktp->getClientOriginalName());

        // Attach file tambahan sesuai kategori
        if ($kategori === 'lembaga') {
            $akta = $request->file('akta_notaris');
            $http->attach('akta_notaris', file_get_contents($akta->getRealPath()), $akta->getClientOriginalName());
        } elseif ($kategori === 'kelompok') {
            $kuasa = $request->file('surat_kuasa');
            $http->attach('surat_kuasa', file_get_contents($kuasa->getRealPath()), $kuasa->getClientOriginalName());
        }

        // Kirim request
        $response = $http->post(config('api.base_url') . '/api/webpages-permohonan-informasi/create', $postData);

        if ($response->successful()) {
            return back()->with('success', 'Permohonan berhasil dikirim. Silahkan cek email Anda untuk informasi lebih lanjut !');
        }

        return back()->withErrors([
            'api' => 'Gagal: ' . $response->status() . ' - ' . $response->body()
        ]);
    }

   public function checkStatus(Request $request)
    {
        $request->validate([
            'nik' => 'required|string',
            'kode_permohonan' => 'required|string',
        ]);

        $nik = $request->input('nik');
        $kode = $request->input('kode_permohonan');

        $response = Http::asForm()->post(config('api.base_url') . '/api/webpages-permohonan-informasi/check-permohonan', [
            'nik' => $nik,
            'kode_permohonan' => $kode,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            if ($data['status'] === 'success' && isset($data['data'])) {
                return view('pages.layanan.cek_status_permohonan_informasi', [
                    'result' => $data['data'],
                    'beritaPPID' => [],
                ]);
            }

            return back()->withErrors([
                'status' => $data['message'] ?? 'Permohonan tidak ditemukan.',
            ])->withInput();
        }

        // Jika request ke API gagal (misalnya 500, timeout, dll)
        return redirect()->route('cek-status.form')
        ->withErrors(['status' => 'Data tidak ditemukan atau terjadi kesalahan.'])
        ->withInput();
        }


}
