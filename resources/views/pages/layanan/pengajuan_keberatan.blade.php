@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Form Pengajuan Keberatan</h1>
    </div>

    <div class="form-layout">
        <div class="form-keberatan">
            <form id="form-keberatan" method="POST" action="{{ route('keberatan.submit') }}" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="permohonan_id" id="permohonan_id">

                <div class="form-group">
                    <label for="kode_permohonan">Kode Permohonan*</label>
                    <input type="text" id="kode_permohonan" name="kode_keberatan" placeholder="Masukan Kode Permohonan Anda">
                    <div class="error-message" id="error-kode_permohonan"></div>
                </div>

                <div class="form-group">
                    <label for="nik">NIK*</label>
                    <input type="text" id="nik" name="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <div class="error-message" id="error-nik"></div>
                </div>

                <button type="button" id="btn-cek-permohonan" class="btn-cari">Cek Data Permohonan</button>

                <div id="form-lanjutan" style="display: none;">
                    <div class="form-group">
                        <label>Alasan Pengajuan Keberatan*</label>
                        <div class="checkbox-group">
                            @foreach([
                                'Penolakan atas permintaan informasi',
                                'Tidak ditanggapinya permintaan informasi',
                                'Tidak dipenuhinya permintaan informasi',
                                'Penyampaian informasi melebihi waktu',
                                'Tidak disediakannya informasi berkala',
                                'Permintaan informasi tidak sesuai',
                                'Pengenaan biaya tidak wajar'
                            ] as $alasan)
                                <label><input type="checkbox" name="alasan_keberatan[]" value="{{ $alasan }}"> {{ $alasan }}</label>
                            @endforeach
                        </div>
                        <div class="error-message" id="error-alasan_keberatan"></div>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="hidden" name="dikuasakan" value="0">
                            <input type="checkbox" id="dikuasakan" name="dikuasakan" value="1"> Pengajuan Keberatan Dikuasakan (Jika Ada)
                        </label>
                    </div>

                    <div id="data-kuasa" style="display: none;">
                        @foreach ([
                            'nama_kuasa' => 'Nama Lengkap',
                            'alamat_kuasa' => 'Alamat',
                            'telepon_kuasa' => 'Nomor Telepon'
                        ] as $id => $label)
                        <div class="form-group">
                            <label for="{{ $id }}">{{ $label }}</label>
                            @if(str_contains($id, 'alamat'))
                            <textarea id="{{ $id }}" name="{{ $id }}" placeholder="Masukan {{ $label }} Anda"></textarea>
                            @else
                            <input type="text" id="{{ $id }}" name="{{ $id }}" placeholder="Masukan {{ $label }} Anda">
                            @endif
                            <div class="error-message" id="error-{{ $id }}"></div>
                        </div>
                        @endforeach

                        @foreach ([
                            'identitas_kuasa' => 'Identitas Kuasa',
                            'surat_kuasa' => 'Surat Kuasa'
                        ] as $id => $label)
                        <div class="form-group file-upload-box">
                            <label>Upload {{ $label }}</label>
                            <div class="upload-area">
                                <input type="file" id="{{ $id }}" name="{{ $id }}">
                                <div class="upload-text">
                                    <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                    <p>Upload {{ $label }}<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                                </div>
                            </div>
                            <div class="error-message" id="error-{{ $id }}"></div>
                        </div>
                        @endforeach
                    </div>

                    <div class="form-group">
                        <label for="kronologi">Kronologi*</label>
                        <textarea id="kronologi" name="kronologi" placeholder="Masukan Kronologi Keberatan Anda"></textarea>
                        <div class="error-message" id="error-kronologi"></div>
                    </div>

                    <div class="form-group file-upload-box">
                        <label>Upload Surat Keberatan</label>
                        <div class="upload-area">
                            <input type="file" id="surat_keberatan" name="surat_keberatan">
                            <div class="upload-text">
                                <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                <p>Upload Surat Keberatan<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btn-submit" class="btn-ajukan">Ajukan Keberatan</button>
                </div>
            </form>
        </div>

        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>
</main>

<script>
    document.getElementById('dikuasakan').addEventListener('change', function () {
        document.getElementById('data-kuasa').style.display = this.checked ? 'block' : 'none';
    });

    document.getElementById('btn-cek-permohonan').addEventListener('click', function () {
        const nik = document.getElementById('nik').value.trim();
        const kode = document.getElementById('kode_permohonan').value.trim();

        if (!nik || !kode) {
            if (!nik) document.getElementById('error-nik').textContent = 'NIK wajib diisi';
            if (!kode) document.getElementById('error-kode_permohonan').textContent = 'Kode permohonan wajib diisi';
            return;
        }

        fetch("{{ route('cek-keberatan.submit') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ nik: nik, kode_keberatan: kode })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('permohonan_id').value = data.data.id;
                document.getElementById('btn-cek-permohonan').style.display = 'none';
                document.getElementById('form-lanjutan').style.display = 'block';
                alert('Data permohonan ditemukan. Silakan lanjutkan pengisian.');
            } else {
                alert(data.message || 'Data permohonan tidak ditemukan.');
            }
        })
        .catch(() => alert('Terjadi kesalahan saat menghubungi server.'));
    });
</script>

<style>
    .container-ppid { padding: 40px; font-family: 'Segoe UI', sans-serif; }
    .judul h1 { font-size: 28px; margin-bottom: 20px; color: #800000; }
    .form-layout { display: flex; gap: 40px; align-items: flex-start; flex-wrap: wrap; }
    .form-keberatan { flex: 2; background-color: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    .form-group { margin-bottom: 20px; }
    label { display: block; font-weight: 600; margin-bottom: 8px; }
    input[type="text"], input[type="file"], textarea { width: 100%; padding: 12px; border: 1.5px solid #ccc; border-radius: 6px; font-size: 14px; outline: none; }
    textarea { height: 120px; resize: vertical; }
    .checkbox-group { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 10px; }
    .checkbox-group label { font-weight: 400; display: flex; align-items: center; gap: 10px; }
    input[type="checkbox"] { accent-color: #800000; width: 18px; height: 18px; }
    .file-upload-box .upload-area { border: 2px dashed #ccc; border-radius: 6px; padding: 20px; text-align: center; position: relative; }
    .file-upload-box input[type="file"] { opacity: 0; position: absolute; top: 0; left: 0; width: 100%; height: 100%; cursor: pointer; }
    .upload-text { font-size: 14px; pointer-events: none; }
    .error-message { color: red; font-size: 14px; margin-top: 5px; }
    @media screen and (max-width: 992px) {
        .form-layout { flex-direction: column; }
    }
</style>
@endsection
