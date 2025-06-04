@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Form Pengajuan Keberatan</h1>
    </div>

    <div class="form-layout">
        <div class="form-keberatan">
            <form id="form-keberatan" method="POST" action="{{ route('keberatan.simpan') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="kode_permohonan">Kode Permohonan*</label>
                    <input type="text" id="kode_permohonan" name="kode_permohonan" placeholder="Masukan Kode Permohonan Anda">
                    <div class="error-message" id="error-kode_permohonan"></div>
                </div>

                <div class="form-group">
                    <label for="nik">NIK*</label>
                    <input type="text" id="nik" name="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <div class="error-message" id="error-nik"></div>
                </div>

                <button type="button" class="btn-cari">Cek Data Permohonan</button>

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
                        <input type="checkbox" id="dikuasakan" name="dikuasakan" value="1">
                        Pengajuan Keberatan Dikuasakan (Jika Ada)
                    </label>
                </div>

                <div id="data-kuasa" style="display: none;">
                    <div class="form-group">
                        <label for="nama_kuasa">Nama Lengkap</label>
                        <input type="text" id="nama_kuasa" name="nama_kuasa" placeholder="Masukan Nama Kuasa Anda">
                        <div class="error-message" id="error-nama_kuasa"></div>
                    </div>

                    <div class="form-group">
                        <label for="alamat_kuasa">Alamat</label>
                        <textarea id="alamat_kuasa" name="alamat_kuasa" placeholder="Masukan Alamat Kuasa Anda"></textarea>
                        <div class="error-message" id="error-alamat_kuasa"></div>
                    </div>

                    <div class="form-group">
                        <label for="telepon_kuasa">Nomor Telepon</label>
                        <input type="text" id="telepon_kuasa" name="telepon_kuasa" placeholder="Masukan Nomor Telepon Kuasa Anda">
                        <div class="error-message" id="error-telepon_kuasa"></div>
                    </div>

                    <div class="form-group file-upload-box">
                        <label>Upload Identitas Kuasa</label>
                        <div class="upload-area">
                            <input type="file" id="identitas_kuasa" name="identitas_kuasa">
                            <div class="upload-text">
                                <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                <p>Upload Identitas Kuasa<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                            </div>
                        </div>
                        <div class="error-message" id="error-identitas_kuasa"></div>
                    </div>

                    <div class="form-group file-upload-box">
                        <label>Upload Surat Kuasa</label>
                        <div class="upload-area">
                            <input type="file" id="surat_kuasa" name="surat_kuasa">
                            <div class="upload-text">
                                <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                <p>Upload Surat Kuasa<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                            </div>
                        </div>
                        <div class="error-message" id="error-surat_kuasa"></div>
                    </div>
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
        setTimeout(() => {
            document.getElementById('data-kuasa').style.display = this.checked ? 'block' : 'none';
        }, 100);
    });

    document.getElementById('btn-submit').addEventListener('click', function (e) {
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        document.querySelectorAll('input, textarea').forEach(el => el.style.borderColor = '');

        let isValid = true;

        function showError(id, message) {
            const err = document.getElementById('error-' + id);
            const input = document.getElementById(id);
            if (err) err.textContent = message;
            if (input) input.style.borderColor = 'red';
            isValid = false;
        }

        const kode = document.getElementById('kode_permohonan').value.trim();
        const nik = document.getElementById('nik').value.trim();
        const kronologi = document.getElementById('kronologi').value.trim();
        const alasanChecked = document.querySelectorAll('input[name="alasan_keberatan[]"]:checked');
        const isKuasa = document.getElementById('dikuasakan').checked;

        if (!kode) showError('kode_permohonan', 'Kode permohonan wajib diisi');
        if (!nik) showError('nik', 'NIK wajib diisi');
        if (!kronologi) showError('kronologi', 'Kronologi wajib diisi');
        if (alasanChecked.length === 0) {
            showError('alasan_keberatan', 'Pilih minimal satu alasan keberatan');
        }

        if (isKuasa) {
            const nama = document.getElementById('nama_kuasa').value.trim();
            const alamat = document.getElementById('alamat_kuasa').value.trim();
            const telepon = document.getElementById('telepon_kuasa').value.trim();
            if (!nama) showError('nama_kuasa', 'Nama kuasa wajib diisi');
            if (!alamat) showError('alamat_kuasa', 'Alamat kuasa wajib diisi');
            if (!telepon) showError('telepon_kuasa', 'Nomor telepon kuasa wajib diisi');
        }

        if (!isValid) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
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
    .btn-cari, .btn-ajukan { background-color: #800000; color: white; font-weight: 600; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease; }
    .btn-cari { margin-top: 10px; margin-bottom: 30px; display: inline-block; }
    .btn-cari:hover, .btn-ajukan:hover { background-color: #374151; }
    .file-upload-box .upload-area { border: 2px dashed #ccc; border-radius: 6px; padding: 20px; text-align: center; position: relative; }
    .file-upload-box input[type="file"] { opacity: 0; position: absolute; top: 0; left: 0; width: 100%; height: 100%; cursor: pointer; }
    .upload-text { font-size: 14px; pointer-events: none; }
    .error-message { color: red; font-size: 14px; margin-top: 5px; }
    @media screen and (max-width: 992px) {
        .form-layout { flex-direction: column; }
    }
</style>
@endsection
