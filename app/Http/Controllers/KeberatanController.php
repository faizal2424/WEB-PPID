<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
class KeberatanController extends Controller
{


    public function store(Request $request)
    {
        try {
            // ✅ Validasi
            $request->validate([
                'permohonan_id' => 'required|numeric',
                'kronologi' => 'required|string',
                'alasan_keberatan' => 'required|array|min:1',
                'surat_keberatan' => 'required|file|max:2048',
                'dikuasakan' => 'nullable|in:0,1',
                'nama_kuasa' => 'required_if:dikuasakan,1|string|nullable',
                'alamat_kuasa' => 'required_if:dikuasakan,1|string|nullable',
                'telepon_kuasa' => 'required_if:dikuasakan,1|string|nullable',
                'identitas_kuasa' => 'required_if:dikuasakan,1|file|max:2048|nullable',
                'surat_kuasa' => 'required_if:dikuasakan,1|file|max:2048|nullable',
            ]);

            // ✅ Data dasar
            $postData = [
                'id_permohonan' => $request->permohonan_id,
                'kronologi' => $request->kronologi,
                'alasan' => json_encode($request->alasan_keberatan),
                'dikuasakan' => $request->dikuasakan ?? 0,
            ];

            if ($request->dikuasakan == 1) {
                $postData['nama_kuasa'] = $request->nama_kuasa;
                $postData['alamat_kuasa'] = $request->alamat_kuasa;
                $postData['telepon_kuasa'] = $request->telepon_kuasa;
            }

            // ✅ Kirim via attach
            $http = Http::asMultipart();

            // Attach surat keberatan
            $suratKeberatan = $request->file('surat_keberatan');
            $http->attach('upload_surat_keberatan', file_get_contents($suratKeberatan->getRealPath()), $suratKeberatan->getClientOriginalName());

            // Attach identitas dan surat kuasa jika dikuasakan
            if ($request->dikuasakan == 1) {
                if ($request->hasFile('identitas_kuasa')) {
                    $ktpKuasa = $request->file('identitas_kuasa');
                    $http->attach('identitas_kuasa', file_get_contents($ktpKuasa->getRealPath()), $ktpKuasa->getClientOriginalName());
                }

                if ($request->hasFile('surat_kuasa')) {
                    $suratKuasa = $request->file('surat_kuasa');
                    $http->attach('surat_kuasa', file_get_contents($suratKuasa->getRealPath()), $suratKuasa->getClientOriginalName());
                }
            }

            // ✅ Kirim ke backend
            $response = $http->post(config('api.base_url') . '/api/webpages-permohonan-informasi/create-keberatan', $postData);
            Log::error('Yii2 Create Keberatan: ' . $response);

            if ($response->successful()) {
                return back()->with('success', 'Pengajuan Keberatan berhasil dikirim. Silahkan cek email Anda untuk informasi lebih lanjut !');
            }
            return back()->withErrors([
                'api' => 'Gagal: ' . $response->status() . ' - ' . $response->body()
            ])->withInput();

        } catch (\Throwable $e) {
            Log::error('Gagal kirim pengajuan keberatan: ' . $e->getMessage());
            return back()->withErrors([
                'status' => 'Terjadi kesalahan server. Silakan coba lagi nanti.'
            ])->withInput();
        }
    }

    public function cekPermohonan(Request $request)
    {
        $nik = $request->nik;
        $kode = $request->kode_permohonan;

        $response = Http::asForm()->post(config('api.base_url') . '/api/webpages-permohonan-informasi/check-permohonan', [
                    'nik' => $request->nik,
                    'kode_permohonan' => $request->kode_permohonan,
                    'from_keberatan' => 1
                ]);

        $result = $response->json();

        Log::debug('RESPON YII2 cek data permohonan:', $result); // Debugging response

        // Cek apakah 'data' dan 'status_verifikasi' ada
        if (
            $response->ok() &&
            isset($result['data']) &&
            isset($result['data']['status_verifikasi']) &&
            $result['data']['status_verifikasi'] === 'Ditolak'
        ) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $result['data']['id']
                ]
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => ($response->json('message') ?? 'Permohonan tidak valid, tidak ditemukan, atau belum ditolak.')
        ]);
    }

    public function checkKeberatan(Request $request)
    {
        $request->validate([
            'nik' => 'required|string',
            'kode_keberatan' => 'required|string',
        ]);

        try {
            $response = Http::asForm()->post(config('api.base_url') . '/api/webpages-permohonan-informasi/check-keberatan', [
                'nik' => $request->nik,
                'kode_keberatan' => $request->kode_keberatan,
            ]);

            $data = $response->json();
            Log::debug('RESPON YII2 cek data keberatan :', $data); // Debugging response

            if ($response->successful()) {


                // Jika sukses dan ada data → tampilkan view
                if ($data['status'] === 'success' && isset($data['data'])) {

                    $beritaPPID = $this->getBeritaPPID();

                    return view('pages.layanan.cek_status_pengajuan_keberatan', [
                        'result' => $data['data'],
                        'beritaPPID' => $beritaPPID,
                    ]);
                }

                // Jika gagal (status error atau tidak ada data)
                return back()->withErrors([
                    'status' => $data['message'] ?? 'Data keberatan tidak ditemukan.',
                ])->withInput();
            }

            // Gagal komunikasi HTTP (non 2xx)
            return redirect()->route('cek-keberatan.form')
                ->withErrors(['status' => 'Data tidak ditemukan atau server tidak merespons.'])
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Gagal cek status keberatan: ' . $e->getMessage());

            return redirect()->route('cek-keberatan.form')
                ->withErrors(['status' => 'Terjadi kesalahan saat menghubungi server.'])
                ->withInput();
        }
    }

        public function formKeberatan()
    {
         $beritaPPID = $this->getBeritaPPID();

        return view('pages.layanan.cek_status_pengajuan_keberatan', [
            'result' => null,
            'beritaPPID' => $beritaPPID,// isi jika ada data berita
        ]);
    }

    private function fetchToken()
    {
        $baseUrl = env('API_BASE_URL');
        return Http::get("{$baseUrl}/api/token")->json()['token'];
    }


    private function getBeritaPPID(): array
    {
        $baseUrl = config('api.base_url');
        $token = $this->fetchToken();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("$baseUrl/api/berita/list");

        if (!$response->ok()) return [];

        $berita = $response->json() ?? [];

        usort($berita, function ($a, $b) {
            return strtotime($b['modified'] ?? '1970-01-01') <=> strtotime($a['modified'] ?? '1970-01-01');
        });

        return $berita;
    }

}
