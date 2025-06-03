@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Form Pengajuan Keberatan</h1>
    </div>

    <div class="form-layout">
        <!-- Form Keberatan -->
        <div class="form-keberatan">
            <form enctype="multipart/form-data">
                <div class="form-group">
                    <label for="kode_permohonan">Kode Permohonan*</label>
                    <input type="text" id="kode_permohonan" placeholder="Masukan Kode Permohonan Anda">
                </div>

                <div class="form-group">
                    <label for="nik">NIK*</label>
                    <input type="text" id="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>

                <button type="button" class="btn-cari">Cek Data Permohonan</button>

                <div class="form-group">
                    <label>Alasan Pengajuan Keberatan*</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox"> Penolakan atas permintaan informasi</label>
                        <label><input type="checkbox"> Tidak ditanggapinya permintaan informasi</label>
                        <label><input type="checkbox"> Tidak dipenuhinya permintaan informasi</label>
                        <label><input type="checkbox"> Penyampaian informasi melebihi waktu</label>
                        <label><input type="checkbox"> Tidak disediakannya informasi berkala</label>
                        <label><input type="checkbox"> Permintaan informasi tidak sesuai</label>
                        <label><input type="checkbox"> Pengenaan biaya tidak wajar</label>
                    </div>
                </div>

              <div class="form-group">
                    <label><input type="checkbox" id="dikuasakan"> Pengajuan Keberatan Dikuasakan (Jika Ada)</label>
            </div>


                <!-- Form Data Kuasa (Tampil Saat Dicentang) -->
                <div id="data-kuasa" style="display: none;">


                    <div class="form-group">
                        <label for="nama_kuasa">Nama Lengkap</label>
                        <input type="text" id="nama_kuasa" placeholder="Masukan Nama Kuasa Anda">
                    </div>

                    <div class="form-group">
                        <label for="alamat_kuasa">Alamat</label>
                        <textarea id="alamat_kuasa" placeholder="Masukan Alamat Kuasa Anda"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="telepon_kuasa">Nomor Telepon</label>
                        <input type="text" id="telepon_kuasa" placeholder="Masukan Nomor Telepon Kuasa Anda">
                    </div>

                    <div class="form-group file-upload-box">
                        <label>Upload Identitas Kuasa*</label>
                        <div class="upload-area">
                            <input type="file">
                            <div class="upload-text">
                                <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                <p>Upload Identitas Kuasa<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                            </div>
                        </div>
                    </div>

                    <div class="form-group file-upload-box">
                        <label>Upload Surat Kuasa*</label>
                        <div class="upload-area">
                            <input type="file">
                            <div class="upload-text">
                                <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                <p>Upload Surat Kuasa<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kronologi">Kronologi*</label>
                    <textarea id="kronologi" placeholder="Masukan Kronologi Keberatan Anda"></textarea>
                </div>

                <div class="form-group file-upload-box">
                    <label>Upload Surat Keberatan</label>
                    <div class="upload-area">
                        <input type="file">
                        <div class="upload-text">
                            <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                            <p>Upload Surat Keberatan<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-ajukan">Ajukan Keberatan</button>
            </form>
        </div>

        <!-- Sidebar Berita -->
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
</script>

<style>
    .container-ppid {
        padding: 40px;
        font-family: 'Segoe UI', sans-serif;
    }

    .judul h1 {
        font-size: 28px;
        margin-bottom: 20px;
        color: #800000;
    }

    .form-layout {
        display: flex;
        gap: 40px;
        align-items: flex-start;
    }

    .form-keberatan {
        flex: 2;
        background-color: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    /* .sidebar-kanan {
        flex: 1;
        background-color: #f5f5f5;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    } */

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
    }

    input[type="text"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 12px;
        border: 1.5px solid;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
    }

    textarea {
        height: 120px;
        resize: vertical;
    }

    .checkbox-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 10px;
    }

    .checkbox-group label {
        font-weight: 400;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    input[type="checkbox"] {
        accent-color: #800000;
        width: 18px;
        height: 18px;
    }

    .btn-cari,
    .btn-ajukan {
        background-color: #800000;
        color: white;
        font-weight: 600;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-cari {
        margin-top: 10px;
        margin-bottom: 30px;
        display: inline-block;
    }

    .btn-cari:hover,
    .btn-ajukan:hover {
        background-color: #374151;
    }

    /* Upload Area */
    .file-upload-box .upload-area {
        border: 2px dashed;
        border-radius: 6px;
        padding: 20px;
        text-align: center;
        position: relative;
    }

    .file-upload-box input[type="file"] {
        opacity: 0;
        position: absolute;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .upload-text {
        font-size: 14px;
        pointer-events: none;
    }

    .dikuasakan-checkbox {
    display: flex;
    justify-content: space-between;
    align-items: center;
    }
    
    .label-checkbox-right {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    }


    @media screen and (max-width: 992px) {
        .form-layout {
            flex-direction: column;
        }
    }
</style>
@endsection
