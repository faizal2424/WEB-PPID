@extends('layouts.app')

@section('content')
<style>
.form-permohonan {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    margin-top: 20px;
}

.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
}

.form-col {
    flex: 1 1 45%;
    min-width: 300px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}

.note-red {
    color: red;
    font-size: 12px;
    margin-bottom: 6px;
    display: block;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 2px solid #2b3f79;
    font-size: 14px;
}

textarea {
    resize: vertical;
}


.btn-submit {
    background-color: #800000;
    color: #fff;
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
}

.btn-submit:hover {
    background-color: #374151;
}

/* Custom Upload Area */
.file-upload-box .upload-area {
    border: 2px dashed #2b3f79;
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
    color: #2b3f79;
    font-size: 14px;
    pointer-events: none;
}
.radio-grid {
    display: flex;
    flex-wrap: wrap; /* memungkinkan item turun ke bawah jika perlu */
    gap: 8px 20px;
    padding-top: 5px;
}

.radio-grid label {
    display: flex;
    flex-direction: row-reverse;
    align-items: center;
    gap: 6px;
    font-weight: normal;
    cursor: pointer;
    white-space: nowrap; /* pastikan teks tidak memecah baris */
}

.radio-grid input[type="radio"] {
    margin: 0; /* menghilangkan margin bawaan */
}


</style>
<main class="container-ppid">
    <div class="judul">
        <h1>Permohonan Informasi Publik</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <h2>Form Permohonan Informasi</h2>

            <form id="form-permohonan" action="{{ route('permohonan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

          {{-- Error Summary --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
                <div class="form-group">
                    <label for="kategori">Kategori Permohonan</label>
                    <select id="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="perorangan" selected>Perorangan</option>
                        <option value="lembaga">Lembaga/Organisasi</option>
                        <option value="kelompok">Kelompok Orang</option>
                    </select>
                </div>

                <!-- Tempat menampilkan isian berdasarkan kategori -->
                <div id="form-kategori-container"></div>

            </form>
            </section>
            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
</main>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const kategoriSelect = document.getElementById('kategori');
        const formContainer = document.getElementById('form-kategori-container');

         // Set default value saat halaman dimuat
            window.addEventListener('DOMContentLoaded', function () {
                kategoriSelect.value = 'perorangan'; // set default
                kategoriSelect.dispatchEvent(new Event('change')); // panggil event untuk load form
            });

        kategoriSelect.addEventListener('change', function () {
            const selected = kategoriSelect.value;
            formContainer.innerHTML = ''; // Bersihkan dulu

            if (selected === 'perorangan') {
                formContainer.innerHTML = `
                    <div class="form-row">
                        <!-- Kolom Kiri -->
                        <div class="form-col">
                            <div class="form-group">
                                <label for="nik">NIK/No.Identitas Pribadi</label>
                                <small class="note-red">(Mohon pastikan nik yang anda masukan sesuai dengan no nik ktp)</small>
                                <input type="text" id="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>

                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" placeholder="Masukan Nama Lengkap Anda" required>
                            </div>

                            <div class="form-group file-upload-box">
                                <label for="ktp">Upload KTP Pribadi</label>
                                <div class="upload-area">
                                    <input type="file" id="ktp" accept="image/*" required>
                                    <div class="upload-text">
                                        <img src="/img/icon/upload.png" alt="Upload Icon" width="60">
                                        <p style="text-align: center;">Upload File KTP Pribadi<br><strong>atau drag file ke sini</strong><br><small>Max 2 MB</small></p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" placeholder="Masukan Nama Alamat Anda" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" placeholder="Masukan Alamat Email Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="telepon">Nomor Telepon</label>
                                <input type="tel" id="telepon" placeholder="Masukan Nomor Telepon Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="pekerjaan">Pekerjaan</label>
                                <input type="text" id="pekerjaan" placeholder="Masukan Pekerjaan Anda" required>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="form-col">
                            <div class="form-group">
                                <label for="rincian">Rincian Informasi</label>
                                <textarea id="rincian" placeholder="Masukan Rincian Informasi" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="tujuan">Tujuan Penggunaan Informasi</label>
                                <textarea id="tujuan" placeholder="Masukan Tujuan Penggunaan Informasi" required></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Cara Memperoleh Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="cara" value="Melihat"> Melihat</label>
                                    <label><input type="radio" name="cara" value="Membaca"> Membaca</label>
                                    <label><input type="radio" name="cara" value="Mendengarkan"> Mendengarkan</label>
                                    <label><input type="radio" name="cara" value="Mencatat"> Mencatat</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Mendapatkan Salinan Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="salinan" value="Softcopy"> Softcopy</label>
                                    <label><input type="radio" name="salinan" value="Hardcopy"> Hardcopy</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Cara Mendapatkan Salinan Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="cara_salinan" value="Mengambil Langsung"> Mengambil Langsung</label>
                                    <label><input type="radio" name="cara_salinan" value="Faksimili"> Faksimili</label>
                                    <label><input type="radio" name="cara_salinan" value="Email"> Email</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-center">
                    <button type="submit" class="btn-submit">Ajukan Permohonan</button>
                </div>
                `;
            }
            else if (selected === 'lembaga') {
                formContainer.innerHTML = `
                    <div class="form-row">
                        <!-- Kolom Kiri -->
                        <div class="form-col">
                            <div class="form-group">
                                <label for="nik">NIK/No.Identitas Pimpinan</label>
                                <small class="note-red">(Mohon pastikan nik yang anda masukan sesuai dengan no nik ktp)</small>
                                <input type="text" id="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>

                            <div class="form-group">
                                <label for="nama">Nama Lembaga / Organisasi</label>
                                <input type="text" id="nama" placeholder="Masukan Nama Lembaga/Organisasi Anda" required>
                            </div>

                            <div class="form-group file-upload-box">
                                <label for="ktp">Upload KTP Pimpinan</label>
                                <div class="upload-area">
                                    <input type="file" id="ktp" accept="image/*" required>
                                    <div class="upload-text">
                                        <img src="/img/icon/upload.png" alt="Upload Icon" width="60">
                                        <p style="text-align: center;">Upload File KTP Pimpinan<br><strong>atau drag file ke sini</strong><br><small>Max 2 MB</small></p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" placeholder="Masukan Nama Alamat Anda" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" placeholder="Masukan Alamat Email Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="telepon">Nomor Telepon</label>
                                <input type="tel" id="telepon" placeholder="Masukan Nomor Telepon Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="pekerjaan">Pekerjaan</label>
                                <input type="text" id="pekerjaan" placeholder="Masukan Pekerjaan Anda" required>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->

                        <div class="form-col">
                            <div class="form-group file-upload-box">
                                <label for="akta-notaris">Upload Akta Notaris Lembaga / Organisasi</label>
                                <div class="upload-area">
                                    <input type="file" id="akta-notaris" accept="image/*" required>
                                    <div class="upload-text">
                                        <img src="/img/icon/upload.png" alt="Upload Icon" width="60">
                                        <p style="text-align: center;">Upload File Akta Notaris<br><strong>atau drag file ke sini</strong><br><small>Max 2 MB</small></p>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="rincian">Rincian Informasi</label>
                                <textarea id="rincian" placeholder="Masukan Rincian Informasi" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="tujuan">Tujuan Penggunaan Informasi</label>
                                <textarea id="tujuan" placeholder="Masukan Tujuan Penggunaan Informasi" required></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Cara Memperoleh Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="cara" value="Melihat"> Melihat</label>
                                    <label><input type="radio" name="cara" value="Membaca"> Membaca</label>
                                    <label><input type="radio" name="cara" value="Mendengarkan"> Mendengarkan</label>
                                    <label><input type="radio" name="cara" value="Mencatat"> Mencatat</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Mendapatkan Salinan Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="salinan" value="Softcopy"> Softcopy</label>
                                    <label><input type="radio" name="salinan" value="Hardcopy"> Hardcopy</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Cara Mendapatkan Salinan Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="cara_salinan" value="Mengambil Langsung"> Mengambil Langsung</label>
                                    <label><input type="radio" name="cara_salinan" value="Faksimili"> Faksimili</label>
                                    <label><input type="radio" name="cara_salinan" value="Email"> Email</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-center">
                    <button type="submit" class="btn-submit">Ajukan Permohonan</button>
                </div>
                `;
            }
            else if (selected === 'kelompok') {
                formContainer.innerHTML = `
                    <div class="form-row">
                        <!-- Kolom Kiri -->
                        <div class="form-col">
                            <div class="form-group">
                                <label for="nik">NIK/No.Pemberi Kuasa</label>
                                <small class="note-red">(Mohon pastikan nik yang anda masukan sesuai dengan no nik ktp)</small>
                                <input type="text" id="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>

                            <div class="form-group">
                                <label for="nama">Nama Kelompok Orang</label>
                                <input type="text" id="nama" placeholder="Masukan Nama Kelompok Orang" required>
                            </div>

                            <div class="form-group file-upload-box">
                                <label for="ktp">Upload KTP Pemberi Kuasa</label>
                                <div class="upload-area">
                                    <input type="file" id="ktp" accept="image/*" required>
                                    <div class="upload-text">
                                        <img src="/img/icon/upload.png" alt="Upload Icon" width="60">
                                        <p style="text-align: center;">Upload File KTP Pemberi Kuasa<br><strong>atau drag file ke sini</strong><br><small>Max 2 MB</small></p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" placeholder="Masukan Nama Alamat Anda" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" placeholder="Masukan Alamat Email Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="telepon">Nomor Telepon</label>
                                <input type="tel" id="telepon" placeholder="Masukan Nomor Telepon Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="pekerjaan">Pekerjaan</label>
                                <input type="text" id="pekerjaan" placeholder="Masukan Pekerjaan Anda" required>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->

                        <div class="form-col">
                            <div class="form-group file-upload-box">
                                <label for="akta-notaris">Upload Surat Kuasa</label>
                                <div class="upload-area">
                                    <input type="file" id="akta-notaris" accept="image/*" required>
                                    <div class="upload-text">
                                        <img src="/img/icon/upload.png" alt="Upload Icon" width="60">
                                        <p  style="text-align: center;"  >Upload File Akta Notaris<br><strong>atau drag file ke sini</strong><br><small>Max 2 MB</small></p>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="rincian">Rincian Informasi</label>
                                <textarea id="rincian" placeholder="Masukan Rincian Informasi" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="tujuan">Tujuan Penggunaan Informasi</label>
                                <textarea id="tujuan" placeholder="Masukan Tujuan Penggunaan Informasi" required></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Cara Memperoleh Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="cara" value="Melihat"> Melihat</label>
                                    <label><input type="radio" name="cara" value="Membaca"> Membaca</label>
                                    <label><input type="radio" name="cara" value="Mendengarkan"> Mendengarkan</label>
                                    <label><input type="radio" name="cara" value="Mencatat"> Mencatat</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Mendapatkan Salinan Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="salinan" value="Softcopy"> Softcopy</label>
                                    <label><input type="radio" name="salinan" value="Hardcopy"> Hardcopy</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Cara Mendapatkan Salinan Informasi</strong></label>
                                <div class="radio-grid">
                                    <label><input type="radio" name="cara_salinan" value="Mengambil Langsung"> Mengambil Langsung</label>
                                    <label><input type="radio" name="cara_salinan" value="Faksimili"> Faksimili</label>
                                    <label><input type="radio" name="cara_salinan" value="Email"> Email</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-center">
                    <button type="submit" class="btn-submit">Ajukan Permohonan</button>
                </div>
                `;
            }
            // Tambahkan else if untuk lembaga dan kelompok orang nanti
        });
    });
</script>
