@extends('layouts.app')

@section('content')

<main class="container-ppid">
    <div class="judul">
        <h1>Permohonan Informasi Publik</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <h2>Form Permohonan Informasi</h2>
           <div class="d-flex justify-content-end mb-2">
                <p class="mb-0">
                    <strong><i>Catatan: Tanda (<span class="text-danger">*</span>) wajib diisi ! File upload maks 2 MB !</i></strong>
                </p>
            </div>

            <style>
                .form-container {
                    display: flex;
                    gap: 2rem;
                    margin-top: 1rem;
                }
                .form-column {
                    flex: 1;
                }
                .form-group {
                    margin-bottom: 1rem;
                }
                label {
                    font-weight: bold;
                    display: block;
                    margin-bottom: 0.3rem;
                }
                input[type="text"],
                input[type="email"],
                input[type="file"],
                select,
                textarea {
                    width: 100%;
                    padding: 0.5rem;
                    box-sizing: border-box;
                    border-radius: 6px;
                    border: 1.5px solid #ccc;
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
                </style>

            <form action="{{ route('permohonan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Kategori Permintaan <span class="text-danger">*</span></label>
                    <select name="kategori_permintaan" id="kategori_permintaan" required>
                        <option value="">Pilih</option>
                        <option value="perorangan" {{ old('kategori_permintaan') == 'perorangan' ? 'selected' : '' }}>Perorangan</option>
                        <option value="lembaga" {{ old('kategori_permintaan') == 'lembaga' ? 'selected' : '' }}>Lembaga</option>
                        <option value="kelompok" {{ old('kategori_permintaan') == 'kelompok' ? 'selected' : '' }}>Kelompok</option>
                    </select>
                </div>

                <div class="form-container">
                    <!-- Kolom Kiri: Data Pemohon -->
                    <div class="form-column">
                        <h3>Data Pemohon</h3>

                        <div class="form-group">
                            <label id="label_nik">NIK <span class="text-danger">*</span></label>
                            <input type="text" name="nik" required value="{{ old('nik') }}" placeholder="Masukan Nomor Induk Kependudukan Anda">
                        </div>
                        <div class="form-group">
                            <div class="mb-3">
                                <label for="ktp_pribadi" class="form-label fw-semibold">Upload KTP <span class="text-danger">*</span></label>

                                <div class="input-group">
                                    <input type="file" class="form-control" id="ktp_pribadi" name="ktp_pribadi" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>

                                <div class="form-text">Format: JPG, PNG, PDF. Maks 2 MB.</div>

                                <!-- Preview Area -->
                                <div id="preview_ktp" class="mt-3 d-none">
                                    <p class="fw-bold">Preview:</p>
                                    <img id="ktp_preview_img" src="#" class="img-thumbnail d-none" style="max-height: 200px;">
                                    <iframe id="ktp_preview_pdf" src="#" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                    <p id="ktp_filename" class="mt-2 text-muted small"></p>
                                </div>
                            </div>
                        </div>


                        <!-- Tambahan kategori khusus -->
                        <div id="lembaga_fields" style="display:none">
                            <div class="form-group">
                                <label>Nama Lembaga <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lembaga" value="{{ old('nama_lembaga') }}">
                            </div>
                            <div class="form-group">
                                <div class="mb-3">
                                    <label for="akta_notaris" class="form-label fw-semibold">Upload Akta Notaris <span class="text-danger">*</span></label>

                                    <div class="input-group">
                                        <input type="file" class="form-control" id="akta_notaris" name="akta_notaris" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>

                                    <div class="form-text">Format: JPG, PNG, PDF. Maks 2 MB.</div>

                                    <!-- Preview Akta Notaris -->
                                    <div id="preview_akta" class="mt-3 d-none">
                                        <p class="fw-bold">Preview:</p>
                                        <img id="akta_preview_img" class="img-thumbnail d-none" style="max-height: 200px;" />
                                        <iframe id="akta_preview_pdf" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                        <p id="akta_filename" class="mt-2 text-muted small"></p>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div id="kelompok_fields" style="display:none">
                            <div class="form-group">
                                <label>Nama Kelompok <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kelompok" value="{{ old('nama_kelompok') }}">
                            </div>
                            <div class="form-group">
                               <div class="mb-3">
                                    <label for="surat_kuasa" class="form-label fw-semibold">Upload Surat Kuasa <span class="text-danger">*</span></label>

                                    <div class="input-group">
                                        <input type="file" class="form-control" id="surat_kuasa" name="surat_kuasa" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>

                                    <div class="form-text">Format: JPG, PNG, PDF. Maks 2 MB.</div>

                                    <!-- Preview Surat Kuasa -->
                                    <div id="preview_kuasa" class="mt-3 d-none">
                                        <p class="fw-bold">Preview:</p>
                                        <img id="kuasa_preview_img" class="img-thumbnail d-none" style="max-height: 200px;" />
                                        <iframe id="kuasa_preview_pdf" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                        <p id="kuasa_filename" class="mt-2 text-muted small"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                       <div id="perorangan_fields">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}">
                            </div>

                            <div class="form-group">
                                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin">
                                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" required>{{ old('alamat') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" required value="{{ old('email') }}">
                        </div>

                        <div class="form-group">
                            <label>No Whatsapp <span class="text-danger">*</span></label>
                            <input type="text" name="telepon" required value="{{ old('telepon') }}">
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan <span class="text-danger">*</span></label>
                            <input type="text" name="pekerjaan" required value="{{ old('pekerjaan') }}">
                        </div>


                    </div>

                    <!-- Kolom Kanan: Informasi yang Diminta -->
                    <div class="form-column">
                        <h3>Informasi yang Diminta</h3>

                        <div class="form-group">
                            <label>Rincian Informasi <span class="text-danger">*</span></label>
                            <textarea name="rincian_informasi" required>{{ old('rincian_informasi') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Tujuan Penggunaan Informasi <span class="text-danger">*</span></label>
                            <textarea name="tujuan_penggunaan" required>{{ old('tujuan_penggunaan') }}</textarea>
                        </div>

                        <!-- Cara Memperoleh Informasi -->
                        <div class="form-group">
                            <label><strong>Cara Memperoleh Informasi <span class="text-danger">*</span></strong></label>
                            <div style="display: flex; flex-direction: column;">
                                <label><input type="radio" name="cara_memperoleh" value="Melihat" {{ old('cara_memperoleh') == 'Melihat' ? 'checked' : '' }} required> Melihat</label>
                                <label><input type="radio" name="cara_memperoleh" value="Membaca" {{ old('cara_memperoleh') == 'Membaca' ? 'checked' : '' }}> Membaca</label>
                                <label><input type="radio" name="cara_memperoleh" value="Mendengarkan" {{ old('cara_memperoleh') == 'Mendengarkan' ? 'checked' : '' }}> Mendengarkan</label>
                                <label><input type="radio" name="cara_memperoleh" value="Mencatat" {{ old('cara_memperoleh') == 'Mencatat' ? 'checked' : '' }}> Mencatat</label>
                            </div>
                        </div>

                        <!-- Salinan Informasi -->
                        <div class="form-group">
                            <label><strong>Salinan Informasi <span class="text-danger">*</span></strong></label>
                            <div style="display: flex; flex-direction: column;">
                                <label><input type="radio" name="salinan_informasi" value="Softcopy" {{ old('salinan_informasi') == 'Softcopy' ? 'checked' : '' }} required> Softcopy</label>
                                <label><input type="radio" name="salinan_informasi" value="Hardcopy" {{ old('salinan_informasi') == 'Hardcopy' ? 'checked' : '' }}> Hardcopy</label>
                            </div>
                        </div>

                        <!-- Cara Mendapatkan Salinan -->
                        <div class="form-group">
                            <label><strong>Cara Mendapatkan Salinan <span class="text-danger">*</span></strong></label>
                            <div style="display: flex; flex-direction: column;">
                                <label><input type="radio" name="cara_mendapatkan" value="Mengambil Langsung" {{ old('cara_mendapatkan') == 'Mengambil Langsung' ? 'checked' : '' }} required> Mengambil Langsung</label>
                                <label><input type="radio" name="cara_mendapatkan" value="Kurir" {{ old('cara_mendapatkan') == 'Kurir' ? 'checked' : '' }}> Kurir</label>
                                <label><input type="radio" name="cara_mendapatkan" value="Pos" {{ old('cara_mendapatkan') == 'Pos' ? 'checked' : '' }}> Pos</label>
                                <label><input type="radio" name="cara_mendapatkan" value="Faksimili" {{ old('cara_mendapatkan') == 'Faksimili' ? 'checked' : '' }}> Faksimili</label>
                                <label><input type="radio" name="cara_mendapatkan" value="Email" {{ old('cara_mendapatkan') == 'Email' ? 'checked' : '' }}> Email</label>
                            </div>
                        </div>



                    </div>
                </div>

                <div style="margin-top: 1.5rem;">
                    <button type="submit" class="btn-ajukan">
                        <span>Ajukan Permohonan</span>
                    </button>
                </div>
            </form>


        </section>

        {{-- Sidebar --}}
        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>
</main>
@endsection

@section('scripts')

<script>
function handlePreview(inputId, containerId, imgId, pdfId, filenameId) {
    const input = document.getElementById(inputId);
    const previewContainer = document.getElementById(containerId);
    const img = document.getElementById(imgId);
    const pdf = document.getElementById(pdfId);
    const filenameText = document.getElementById(filenameId);

    if (!input || !previewContainer || !img || !pdf || !filenameText) {
        console.error("Element preview tidak ditemukan. Periksa ID-nya.");
        return;
    }

    input.addEventListener('change', function (e) {
        const file = e.target.files[0];

        if (!file) {
            previewContainer.classList.add('d-none');
            img.classList.add('d-none');
            pdf.classList.add('d-none');
            return;
        }

        // Validasi ukuran maksimal 2 MB
        const maxSize = 2 * 1024 * 1024; // 2 MB dalam byte
        if (file.size > maxSize) {
            alert('Ukuran file tidak boleh lebih dari 2 MB.');
            e.target.value = ''; // Reset input file
            previewContainer.classList.add('d-none');
            img.classList.add('d-none');
            pdf.classList.add('d-none');
            filenameText.textContent = '';
            return;
        }

        const fileType = file.type;
        filenameText.textContent = "Nama file: " + file.name;
        previewContainer.classList.remove('d-none');

        if (fileType.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.classList.remove('d-none');
                pdf.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        } else if (fileType === 'application/pdf') {
            const reader = new FileReader();
            reader.onload = function (e) {
                pdf.src = e.target.result;
                pdf.classList.remove('d-none');
                img.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            img.classList.add('d-none');
            pdf.classList.add('d-none');
            filenameText.textContent = "File tidak didukung untuk preview.";
        }
    });
    }


    function toggleKategoriFields(kategori) {
        const lembagaFields = document.getElementById('lembaga_fields');
        const kelompokFields = document.getElementById('kelompok_fields');
        const peroranganFields = document.getElementById('perorangan_fields');
        const labelNik = document.getElementById('label_nik');

        if (!lembagaFields || !kelompokFields || !peroranganFields || !labelNik) {
            console.error("Elemen kategori tidak ditemukan. Periksa ID HTML Anda.");
            return;
        }

        lembagaFields.style.display = 'none';
        kelompokFields.style.display = 'none';
        peroranganFields.style.display = 'none';

        if (kategori === 'lembaga') {
            lembagaFields.style.display = 'block';
            labelNik.innerHTML = 'NIK Pimpinan <span class="text-danger">*</span>';
        } else if (kategori === 'kelompok') {
            kelompokFields.style.display = 'block';
            labelNik.innerHTML = 'NIK Perwakilan Kelompok <span class="text-danger">*</span>';
        } else {
            peroranganFields.style.display = 'block';
            labelNik.innerHTML = 'NIK <span class="text-danger">*</span>';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Init kategori toggle
        const kategoriSelect = document.getElementById('kategori_permintaan');
        if (kategoriSelect) {
            toggleKategoriFields(kategoriSelect.value);
            kategoriSelect.addEventListener('change', function () {
                toggleKategoriFields(this.value);
            });
        }

        // Init preview untuk semua file
        handlePreview('ktp_pribadi', 'preview_ktp', 'ktp_preview_img', 'ktp_preview_pdf', 'ktp_filename');
        handlePreview('akta_notaris', 'preview_akta', 'akta_preview_img', 'akta_preview_pdf', 'akta_filename');
        handlePreview('surat_kuasa', 'preview_kuasa', 'kuasa_preview_img', 'kuasa_preview_pdf', 'kuasa_filename');
    });
        // Validasi NIK
    const nikInput = document.querySelector('input[name="nik"]');
    nikInput.addEventListener('input', function () {
        // Hapus karakter non-angka
        this.value = this.value.replace(/\D/g, '');
        // Batasi maksimal 16 karakter
        if (this.value.length > 16) {
            this.value = this.value.slice(0, 16);
        }
    });

    // Validasi No Whatsapp
    const waInput = document.querySelector('input[name="telepon"]');
    waInput.addEventListener('input', function () {
        // Hapus karakter non-angka
        this.value = this.value.replace(/\D/g, '');
        // Batasi maksimal 15 karakter
        if (this.value.length > 15) {
            this.value = this.value.slice(0, 15);
        }
    });

    // Validasi saat submit
    const form = document.querySelector('form');
    form.addEventListener('submit', function (e) {
        let valid = true;
        const nikVal = nikInput.value.trim();
        const waVal = waInput.value.trim();

        // Cek panjang NIK dan hanya angka
        if (!/^\d{16}$/.test(nikVal)) {
            valid = false;
            alert('NIK harus 16 digit angka.');
        }

        // Cek WhatsApp: mulai dengan 08 dan hanya angka
        if (!/^08\d{7,13}$/.test(waVal)) {
            valid = false;
            alert('Nomor WhatsApp harus dimulai dengan 08 dan maksimal 15 digit angka.');
        }

        if (!valid) {
            e.preventDefault(); // Batalkan submit
        }
    });
</script>

@endsection
