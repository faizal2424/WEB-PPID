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
        $request->validate([
            'permohonan_id' => 'required|numeric',
            'kronologi' => 'required|string',
            'alasan_keberatan' => 'required|array|min:1',
            'surat_keberatan' => 'required|file|max:5120', // 5 MB

            'dikuasakan' => 'nullable|in:0,1',
            'nama_kuasa' => 'required_if:dikuasakan,1|string|nullable',
            'alamat_kuasa' => 'required_if:dikuasakan,1|string|nullable',
            'telepon_kuasa' => 'required_if:dikuasakan,1|string|nullable',
            'identitas_kuasa' => 'required_if:dikuasakan,1|file|max:5120|nullable',
            'surat_kuasa' => 'required_if:dikuasakan,1|file|max:5120|nullable',
        ]);

        try {
            // Susun body multipart
            $multipart = [
                ['name' => 'permohonan_id', 'contents' => $request->permohonan_id],
                ['name' => 'kronologi', 'contents' => $request->kronologi],
                ['name' => 'alasan', 'contents' => json_encode($request->alasan_keberatan)],
                ['name' => 'dikuasakan', 'contents' => $request->dikuasakan ?? 0],
                [
                    'name'     => 'upload_surat_keberatan',
                    'contents' => fopen($request->file('surat_keberatan')->getPathname(), 'r'),
                    'filename' => $request->file('surat_keberatan')->getClientOriginalName(),
                ],
            ];

            if ($request->dikuasakan == 1) {
                $multipart[] = ['name' => 'nama_kuasa', 'contents' => $request->nama_kuasa];
                $multipart[] = ['name' => 'alamat_kuasa', 'contents' => $request->alamat_kuasa];
                $multipart[] = ['name' => 'telp_kuasa', 'contents' => $request->telepon_kuasa];

                $multipart[] = [
                    'name'     => 'identitas_kuasa',
                    'contents' => fopen($request->file('identitas_kuasa')->getPathname(), 'r'),
                    'filename' => $request->file('identitas_kuasa')->getClientOriginalName(),
                ];
                $multipart[] = [
                    'name'     => 'surat_kuasa',
                    'contents' => fopen($request->file('surat_kuasa')->getPathname(), 'r'),
                    'filename' => $request->file('surat_kuasa')->getClientOriginalName(),
                ];
            }

            // Buat permintaan manual multipart ke endpoint Yii2
            $response = Http::timeout(30)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'multipart/form-data'
                ])
                ->send('POST', config('api.base_url') . '/api/webpages-permohonan-informasi/create-keberatan', [
                    'multipart' => $multipart
                ]);

            $result = $response->json();

            if ($response->successful() && $result['status'] === 'success') {
                return redirect()->route('keberatan.form')->with('success', 'Pengajuan keberatan berhasil dikirim.');
            }

            return back()->withErrors([
                'status' => $result['message'] ?? 'Gagal mengirim keberatan.',
            ])->withInput();

        } catch (\Throwable $e) {
            Log::error('Gagal kirim pengajuan keberatan: ' . $e->getMessage());
            return back()->withErrors([
                'status' => 'Terjadi kesalahan server. Silakan coba lagi nanti.'
            ])->withInput();
        }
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

            if ($response->successful()) {
                $data = $response->json();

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

    private function getBeritaPPID(): array
    {
        $baseUrl = config('api.base_url');
        $key = env('TOKEN_SECRET_KEY', 'default_key');
        $timeSlot = floor(time() / 300);
        $token = hash_hmac('sha256', $timeSlot, $key);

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
