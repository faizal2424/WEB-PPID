@extends('layouts.app')

@section('content')

<main class="container-ppid">
    <div class="judul">
        <h1>{{ __('permohonan_informasi.title') }}</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <h2>{{ __('permohonan_informasi.form.title') }}</h2>
            <div class="d-flex justify-content-end mb-2">
                <p class="mb-0">
                    <strong><i>{!! __('permohonan_informasi.form.note') !!}</i></strong>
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
                    <label for="kategori_permintaan" id="label_kategori_permintaan" class="form-label">
                        {{ __('permohonan_informasi.form.kategori_permintaan') }} <span class="text-danger">*</span>
                    </label>
                    <select name="kategori_permintaan" id="kategori_permintaan" required>
                        <option value="">{{ __('permohonan_informasi.form.option.pilih') }}</option>
                        <option value="perorangan" {{ old('kategori_permintaan') == 'perorangan' ? 'selected' : '' }}>
                            {{ __('permohonan_informasi.form.option.perorangan') }}
                        </option>
                        <option value="lembaga" {{ old('kategori_permintaan') == 'lembaga' ? 'selected' : '' }}>
                            {{ __('permohonan_informasi.form.option.lembaga') }}
                        </option>
                        <option value="kelompok" {{ old('kategori_permintaan') == 'kelompok' ? 'selected' : '' }}>
                            {{ __('permohonan_informasi.form.option.kelompok') }}
                        </option>
                    </select>
                    <div class="error-message" id="error-kategori-permintaan"></div>
                </div>

                <div class="form-container">
                    <!-- Kolom Kiri: Data Pemohon -->
                    <div class="form-column">
                        <h3>{{ __('permohonan_informasi.form.data_pemohon') }}</h3>

                        <div class="form-group">
                            <label for="nik" id="label_nik" class="form-label">
                                {{ __('permohonan_informasi.form.nik') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nik" name="nik" class="form-control" maxlength="16" required
                                value="{{ old('nik') }}"
                                placeholder="{{ __('permohonan_informasi.form.nik_placeholder') }}"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="error-message" id="error-nik"></div>
                        </div>

                        <div class="form-group">
                            <div class="mb-3">
                                <label for="ktp_pribadi" id="label_ktp_pribadi" class="form-label fw-semibold">
                                    {{ __('permohonan_informasi.form.upload_ktp') }} <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="file" class="form-control" id="ktp_pribadi" name="ktp_pribadi" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>
                                <div class="form-text">{{ __('permohonan_informasi.form.format_file') }}</div>

                                <!-- Preview Area -->
                                <div id="preview_ktp" class="mt-3 d-none">
                                    <p class="fw-bold">{{ __('permohonan_informasi.form.preview') }}</p>
                                    <img id="ktp_preview_img" src="#" class="img-thumbnail d-none" style="max-height: 200px;">
                                    <iframe id="ktp_preview_pdf" src="#" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                    <p id="ktp_filename" class="mt-2 text-muted small"></p>
                                </div>
                            </div>
                            <div class="error-message" id="error-ktp-pribadi"></div>
                        </div>

                        <!-- Lembaga -->
                        <div id="lembaga_fields" style="display:none">
                            <div class="form-group">
                                <label for="nama_lembaga" id="label_nama_lembaga" class="form-label">
                                    {{ __('permohonan_informasi.form.nama_lembaga') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="nama_lembaga" name="nama_lembaga" class="form-control" value="{{ old('nama_lembaga') }}"
                                    placeholder="{{ __('permohonan_informasi.form.nama_lembaga_placeholder') }}">
                                <div class="error-message" id="error-nama-lembaga"></div>
                            </div>
                            <div class="form-group">
                                <div class="mb-3">
                                    <label for="akta_notaris" id="label_akta_notaris" class="form-label fw-semibold">
                                        {{ __('permohonan_informasi.form.upload_akta') }} <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="akta_notaris" name="akta_notaris" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>
                                    <div class="form-text">{{ __('permohonan_informasi.form.format_file') }}</div>

                                    <div id="preview_akta" class="mt-3 d-none">
                                        <p class="fw-bold">{{ __('permohonan_informasi.form.preview') }}</p>
                                        <img id="akta_preview_img" class="img-thumbnail d-none" style="max-height: 200px;" />
                                        <iframe id="akta_preview_pdf" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                        <p id="akta_filename" class="mt-2 text-muted small"></p>
                                    </div>
                                </div>
                                <div class="error-message" id="error-akta-notaris"></div>
                            </div>
                        </div>

                        <!-- Kelompok -->
                        <div id="kelompok_fields" style="display:none">
                            <div class="form-group">
                                <label for="nama_kelompok" id="label_nama_kelompok" class="form-label">
                                    {{ __('permohonan_informasi.form.nama_kelompok') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="nama_kelompok" name="nama_kelompok" class="form-control" value="{{ old('nama_kelompok') }}"
                                    placeholder="{{ __('permohonan_informasi.form.nama_kelompok_placeholder') }}">
                                <div class="error-message" id="error-nama-kelompok"></div>
                            </div>
                            <div class="form-group">
                                <div class="mb-3">
                                    <label for="surat_kuasa" id="label_surat_kuasa" class="form-label fw-semibold">
                                        {{ __('permohonan_informasi.form.upload_kuasa') }} <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="surat_kuasa" name="surat_kuasa" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>
                                    <div class="form-text">{{ __('permohonan_informasi.form.format_file') }}</div>

                                    <div id="preview_kuasa" class="mt-3 d-none">
                                        <p class="fw-bold">{{ __('permohonan_informasi.form.preview') }}</p>
                                        <img id="kuasa_preview_img" class="img-thumbnail d-none" style="max-height: 200px;" />
                                        <iframe id="kuasa_preview_pdf" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                        <p id="kuasa_filename" class="mt-2 text-muted small"></p>
                                    </div>
                                </div>
                                <div class="error-message" id="error-surat-kuasa"></div>
                            </div>
                        </div>

                        <!-- Perorangan -->
                        <div id="perorangan_fields">
                            <div class="form-group">
                                <label for="nama_lengkap" id="label_nama_lengkap" class="form-label">
                                    {{ __('permohonan_informasi.form.nama_lengkap') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                                    placeholder="{{ __('permohonan_informasi.form.nama_lengkap_placeholder') }}">
                                <div class="error-message" id="error-nama-lengkap"></div>
                            </div>

                            <div class="form-group">
                                <label for="jenis_kelamin" id="label_jenis_kelamin" class="form-label">
                                    {{ __('permohonan_informasi.form.jenis_kelamin') }} <span class="text-danger">*</span>
                                </label>
                                <select name="jenis_kelamin">
                                    <option value="">{{ __('permohonan_informasi.form.option.pilih') }}</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                        {{ __('permohonan_informasi.form.options.laki_laki') }}
                                    </option>
                                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                        {{ __('permohonan_informasi.form.options.perempuan') }}
                                    </option>
                                </select>
                                <div class="error-message" id="error-jenis-kelamin"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat" id="label_alamat" class="form-label">
                                {{ __('permohonan_informasi.form.alamat') }} <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" id="alamat" class="form-control" required>{{ old('alamat') }}</textarea>
                            <div class="error-message" id="error-alamat"></div>
                        </div>

                        <div class="form-group">
                            <label for="email" id="label_email" class="form-label">
                                {{ __('permohonan_informasi.form.email') }} <span class="text-danger">*</span>
                            </label>
                            <input type="email" id="email" name="email" required value="{{ old('email') }}">
                            <div class="error-message" id="error-email"></div>
                        </div>

                        <div class="form-group">
                            <label for="telepon" id="label_telepon" class="form-label">
                                {{ __('permohonan_informasi.form.telepon') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="telepon" name="telepon" required maxlength="13" value="{{ old('telepon') }}"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="error-message" id="error-telepon"></div>
                        </div>

                        <div class="form-group">
                            <label for="pekerjaan" id="label_pekerjaan" class="form-label">
                                {{ __('permohonan_informasi.form.pekerjaan') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="pekerjaan" name="pekerjaan" required value="{{ old('pekerjaan') }}">
                            <div class="error-message" id="error-pekerjaan"></div>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="form-column">
                        <h3>{{ __('permohonan_informasi.form.informasi_diminta') }}</h3>

                        <div class="form-group">
                            <label for="rincian_informasi" id="label_rincian_informasi" class="form-label">
                                {{ __('permohonan_informasi.form.rincian_informasi') }} <span class="text-danger">*</span>
                            </label>
                            <textarea id="rincian_informasi" name="rincian_informasi" required placeholder="{{ __('permohonan_informasi.form.rincian_informasi_placeholder') }}">{{ old('rincian_informasi') }}</textarea>
                            <div class="error-message" id="error-rincian-informasi"></div>
                        </div>

                        <div class="form-group">
                            <label for="tujuan_penggunaan" id="label_tujuan_penggunaan" class="form-label">
                                {{ __('permohonan_informasi.form.tujuan_penggunaan') }} <span class="text-danger">*</span>
                            </label>
                            <textarea id="tujuan_penggunaan" name="tujuan_penggunaan" required placeholder="{{ __('permohonan_informasi.form.tujuan_penggunaan_placeholder') }}">{{ old('tujuan_penggunaan') }}</textarea>
                            <div class="error-message" id="error-tujuan-penggunaan"></div>
                        </div>

                        <div class="form-group">
                            <label for="cara_memperoleh" id="label_cara_memperoleh" class="form-label"><strong>{{ __('permohonan_informasi.form.cara_memperoleh') }} <span class="text-danger">*</span></strong></label>
                            <div style="display: flex; flex-direction: column;">
                                @foreach (__('permohonan_informasi.form.cara_memperoleh_options') as $key => $label)
                                    <label>
                                        <input type="radio" name="cara_memperoleh" value="{{ $key }}"
                                            {{ old('cara_memperoleh') == $key ? 'checked' : '' }} required>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                            <div class="error-message" id="error-cara-memperoleh"></div>
                        </div>

                        <div class="form-group">
                            <label for="salinan_informasi" id="label_salinan_informasi" class="form-label"><strong>{{ __('permohonan_informasi.form.salinan_informasi') }} <span class="text-danger">*</span></strong></label>
                            <div style="display: flex; flex-direction: column;">
                                @foreach (__('permohonan_informasi.form.salinan_informasi_options') as $key => $label)
                                    <label>
                                        <input type="radio" name="salinan_informasi" value="{{ $key }}"
                                            {{ old('salinan_informasi') == $key ? 'checked' : '' }} required>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                            <div class="error-message" id="error-salinan-informasi"></div>
                        </div>

                        <div class="form-group">
                            <label for="cara_mendapatkan" id="label_cara_mendapatkan" class="form-label"><strong>{{ __('permohonan_informasi.form.cara_mendapatkan') }} <span class="text-danger">*</span></strong></label>
                            <div style="display: flex; flex-direction: column;">
                                @foreach (__('permohonan_informasi.form.cara_mendapatkan_options') as $key => $label)
                                    <label>
                                        <input type="radio" name="cara_mendapatkan" value="{{ $key }}"
                                            {{ old('cara_mendapatkan') == $key ? 'checked' : '' }} required>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                            <div class="error-message" id="error-cara-mendapatkan"></div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 1.5rem;">
                    <button type="submit" class="btn-submit" id="btn-ajukan">
                        <span>{{ __('permohonan_informasi.form.btn_submit') }}</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Sidebar --}}
        <aside class="sidebar-kanan">
            <h2>{{ __('permohonan_informasi.sidebar.berita') }}</h2>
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

            const fileType = file.type;
            filenameText.textContent = "{{ __('permohonan_informasi.form.preview') }} " + file.name;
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
                filenameText.textContent = "{{ __('permohonan_informasi.form.errors.file_not_supported') }}";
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
            labelNik.innerHTML = '{{ __("permohonan_informasi.form.nik") }} Pimpinan <span class="text-danger">*</span>';
        } else if (kategori === 'kelompok') {
            kelompokFields.style.display = 'block';
            labelNik.innerHTML = '{{ __("permohonan_informasi.form.nik") }} Perwakilan Kelompok <span class="text-danger">*</span>';
        } else {
            peroranganFields.style.display = 'block';
            labelNik.innerHTML = '{{ __("permohonan_informasi.form.nik") }} <span class="text-danger">*</span>';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const kategoriSelect = document.getElementById('kategori_permintaan');
        if (kategoriSelect) {
            toggleKategoriFields(kategoriSelect.value);
            kategoriSelect.addEventListener('change', function () {
                toggleKategoriFields(this.value);
            });
        }

        handlePreview('ktp_pribadi', 'preview_ktp', 'ktp_preview_img', 'ktp_preview_pdf', 'ktp_filename');
        handlePreview('akta_notaris', 'preview_akta', 'akta_preview_img', 'akta_preview_pdf', 'akta_filename');
        handlePreview('surat_kuasa', 'preview_kuasa', 'kuasa_preview_img', 'kuasa_preview_pdf', 'kuasa_filename');
    });

document.getElementById('btn-ajukan').addEventListener('click', function (e) {
    const form = document.getElementById('form-permohonan');
    const kategori = document.getElementById('kategori_permintaan').value;
    let isValid = true;

    // --- Validasi Kategori Permintaan ---
    const errorKategori = document.getElementById('error-kategori-permintaan');
    errorKategori.textContent = '';
    if (!kategori) {
        errorKategori.textContent = '{{ __("permohonan_informasi.form.validation.kategori_permintaan_required") }}';
        isValid = false;
    }

    // --- Validasi NIK ---
    const nik = document.getElementById('nik');
    const errorNik = document.getElementById('error-nik');
    errorNik.textContent = '';
    const nikValue = nik.value.trim();
    if (kategori) {
        if (!nikValue) {
            errorNik.textContent = '{{ __("permohonan_informasi.form.validation.nik_required") }}';
            isValid = false;
        } else if (!/^\d{16}$/.test(nikValue)) {
            errorNik.textContent = '{{ __("permohonan_informasi.form.validation.nik_format") }}';
            isValid = false;
        }
    }

    // --- Nama berdasarkan kategori ---
    const namaLengkap = document.getElementById('nama_lengkap');
    const errorNamaLengkap = document.getElementById('error-nama-lengkap');
    const namaLembaga = document.getElementById('nama_lembaga');
    const errorNamaLembaga = document.getElementById('error-nama-lembaga');
    const namaKelompok = document.getElementById('nama_kelompok');
    const errorNamaKelompok = document.getElementById('error-nama-kelompok');

    if (kategori === 'perorangan' && namaLengkap) {
        errorNamaLengkap.textContent = '';
        if (namaLengkap.value.trim() === '') {
            errorNamaLengkap.textContent = '{{ __("permohonan_informasi.form.validation.nama_lengkap_required") }}';
            isValid = false;
        }
    }
    if (kategori === 'lembaga' && namaLembaga) {
        errorNamaLembaga.textContent = '';
        if (namaLembaga.value.trim() === '') {
            errorNamaLembaga.textContent = '{{ __("permohonan_informasi.form.validation.nama_lembaga_required") }}';
            isValid = false;
        }
    }
    if (kategori === 'kelompok' && namaKelompok) {
        errorNamaKelompok.textContent = '';
        if (namaKelompok.value.trim() === '') {
            errorNamaKelompok.textContent = '{{ __("permohonan_informasi.form.validation.nama_kelompok_required") }}';
            isValid = false;
        }
    }

    // --- Jenis Kelamin ---
    const jenisKelamin = document.querySelector('select[name="jenis_kelamin"]');
    const errorJenisKelamin = document.getElementById('error-jenis-kelamin');
    errorJenisKelamin.textContent = '';
    if (kategori && jenisKelamin && jenisKelamin.value === '') {
        errorJenisKelamin.textContent = '{{ __("permohonan_informasi.form.validation.jenis_kelamin_required") }}';
        isValid = false;
    }

    // --- Alamat, Email, Pekerjaan ---
    const alamat = document.getElementById('alamat');
    const errorAlamat = document.getElementById('error-alamat');
    const email = document.getElementById('email');
    const errorEmail = document.getElementById('error-email');
    const pekerjaan = document.querySelector('input[name="pekerjaan"]');
    const errorPekerjaan = document.getElementById('error-pekerjaan');

    if (kategori) {
        errorAlamat.textContent = '';
        if (alamat && alamat.value.trim() === '') {
            errorAlamat.textContent = '{{ __("permohonan_informasi.form.validation.alamat_required") }}';
            isValid = false;
        }

        errorEmail.textContent = '';
        const emailVal = email.value.trim();
        if (email && emailVal === '') {
            errorEmail.textContent = '{{ __("permohonan_informasi.form.validation.email_required") }}';
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
            errorEmail.textContent = '{{ __("permohonan_informasi.form.validation.email_format") }}';
            isValid = false;
        }

        errorPekerjaan.textContent = '';
        if (pekerjaan && pekerjaan.value.trim() === '') {
            errorPekerjaan.textContent = '{{ __("permohonan_informasi.form.validation.pekerjaan_required") }}';
            isValid = false;
        }
    }

    // --- Rincian & Tujuan ---
    const rincianInformasi = document.getElementById('rincian_informasi');
    const errorRincian = document.getElementById('error-rincian-informasi');
    const tujuan = document.getElementById('tujuan_penggunaan');
    const errorTujuan = document.getElementById('error-tujuan-penggunaan');
    if (kategori) {
        errorRincian.textContent = '';
        if (rincianInformasi && rincianInformasi.value.trim() === '') {
            errorRincian.textContent = '{{ __("permohonan_informasi.form.validation.rincian_informasi_required") }}';
            isValid = false;
        }
        errorTujuan.textContent = '';
        if (tujuan && tujuan.value.trim() === '') {
            errorTujuan.textContent = '{{ __("permohonan_informasi.form.validation.tujuan_penggunaan_required") }}';
            isValid = false;
        }
    }

    // --- Pilihan Cara Memperoleh, Salinan, Mendapatkan ---
    const caraMemperoleh = document.querySelector('input[name="cara_memperoleh"]:checked');
    const errorCara = document.getElementById('error-cara-memperoleh');
    const salinan = document.querySelector('input[name="salinan_informasi"]:checked');
    const errorSalinan = document.getElementById('error-salinan-informasi');
    const caraDapat = document.querySelector('input[name="cara_mendapatkan"]:checked');
    const errorDapat = document.getElementById('error-cara-mendapatkan');

    if (kategori) {
        errorCara.textContent = '';
        if (!caraMemperoleh) {
            errorCara.textContent = '{{ __("permohonan_informasi.form.validation.cara_memperoleh_required") }}';
            isValid = false;
        }
        errorSalinan.textContent = '';
        if (!salinan) {
            errorSalinan.textContent = '{{ __("permohonan_informasi.form.validation.salinan_informasi_required") }}';
            isValid = false;
        }
        errorDapat.textContent = '';
        if (!caraDapat) {
            errorDapat.textContent = '{{ __("permohonan_informasi.form.validation.cara_mendapatkan_required") }}';
            isValid = false;
        }
    }

    // --- No. WhatsApp ---
    const telepon = document.getElementById('telepon');
    const errorTelp = document.getElementById('error-telepon');
    errorTelp.textContent = '';
    if (kategori && telepon) {
        const telVal = telepon.value.trim();
        if (telVal === '') {
            errorTelp.textContent = '{{ __("permohonan_informasi.form.validation.telepon_required") }}';
            isValid = false;
        } else if (!/^08[0-9]{8,11}$/.test(telVal)) {
            errorTelp.textContent = '{{ __("permohonan_informasi.form.validation.telepon_format") }}';
            isValid = false;
        }
    }

    // --- Validasi Upload KTP ---
    const ktp = document.getElementById('ktp_pribadi');
    const errorKtp = document.getElementById('error-ktp-pribadi');
    errorKtp.textContent = '';
    if (kategori && ktp) {
        if (!ktp.files.length) {
            errorKtp.textContent = '{{ __("permohonan_informasi.form.validation.ktp_required") }}';
            isValid = false;
        } else {
            const file = ktp.files[0];
            if (!['application/pdf', 'image/jpeg', 'image/png'].includes(file.type)) {
                errorKtp.textContent = '{{ __("permohonan_informasi.form.validation.file_format") }}';
                isValid = false;
            } else if (file.size > 2 * 1024 * 1024) {
                errorKtp.textContent = '{{ __("permohonan_informasi.form.validation.file_size") }}';
                isValid = false;
            }
        }
    }

    // --- Upload Akta Notaris ---
    const akta = document.getElementById('akta_notaris');
    const errorAkta = document.getElementById('error-akta-notaris');
    errorAkta.textContent = '';
    if (kategori === 'lembaga' && akta) {
        if (!akta.files.length) {
            errorAkta.textContent = '{{ __("permohonan_informasi.form.validation.akta_required") }}';
            isValid = false;
        } else {
            const file = akta.files[0];
            if (!['application/pdf', 'image/jpeg', 'image/png'].includes(file.type)) {
                errorAkta.textContent = '{{ __("permohonan_informasi.form.validation.file_format") }}';
                isValid = false;
            } else if (file.size > 2 * 1024 * 1024) {
                errorAkta.textContent = '{{ __("permohonan_informasi.form.validation.file_size") }}';
                isValid = false;
            }
        }
    }

    // --- Upload Surat Kuasa ---
    const kuasa = document.getElementById('surat_kuasa');
    const errorKuasa = document.getElementById('error-surat-kuasa');
    errorKuasa.textContent = '';
    if (kategori === 'kelompok' && kuasa) {
        if (!kuasa.files.length) {
            errorKuasa.textContent = '{{ __("permohonan_informasi.form.validation.kuasa_required") }}';
            isValid = false;
        } else {
            const file = kuasa.files[0];
            if (!['application/pdf', 'image/jpeg', 'image/png'].includes(file.type)) {
                errorKuasa.textContent = '{{ __("permohonan_informasi.form.validation.file_format") }}';
                isValid = false;
            } else if (file.size > 2 * 1024 * 1024) {
                errorKuasa.textContent = '{{ __("permohonan_informasi.form.validation.file_size") }}';
                isValid = false;
            }
        }
    }

    // --- Validasi HTML Bawaan ---
    if (!form.checkValidity()) {
        form.reportValidity();
        e.preventDefault();
        return;
    }

    if (!isValid) {
        e.preventDefault();
    }
});

// ------------------------//
// LIVE VALIDATION UTILITY //
// ----------------------- //
function addLiveValidation(inputId, errorId, validator = null) {
    const input = document.getElementById(inputId);
    const error = document.getElementById(errorId);

    if (input && error) {
        const validate = () => {
            const value = input.value.trim();
            const errorMessage = validator 
                ? validator(value) 
                : (!value ? '{{ __("permohonan_informasi.form.error.required_field") }}' : '');
            error.textContent = errorMessage || '';
        };

        input.addEventListener('input', validate);
        input.addEventListener('blur', validate);
    }
}

// Live validation untuk input teks
addLiveValidation('nik', 'error-nik', v => {
    if (!v) return '{{ __("permohonan_informasi.form.error.nik_required") }}';
    if (!/^\d{16}$/.test(v)) return '{{ __("permohonan_informasi.form.error.nik_format") }}';
    return '';
});

addLiveValidation('email', 'error-email', v => {
    if (!v) return '{{ __("permohonan_informasi.form.error.email_required") }}';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return '{{ __("permohonan_informasi.form.error.email_invalid") }}';
    return '';
});

addLiveValidation('telepon', 'error-telepon', v => {
    if (!v) return '{{ __("permohonan_informasi.form.error.telepon_required") }}';
    if (!/^08[0-9]{8,11}$/.test(v)) return '{{ __("permohonan_informasi.form.error.telepon_format") }}';
    return '';
});

addLiveValidation('nama_lengkap', 'error-nama-lengkap', v => !v ? '{{ __("permohonan_informasi.form.error.nama_lengkap_required") }}' : '');
addLiveValidation('nama_lembaga', 'error-nama-lembaga', v => !v ? '{{ __("permohonan_informasi.form.error.nama_lembaga_required") }}' : '');
addLiveValidation('nama_kelompok', 'error-nama-kelompok', v => !v ? '{{ __("permohonan_informasi.form.error.nama_kelompok_required") }}' : '');
addLiveValidation('alamat', 'error-alamat', v => !v ? '{{ __("permohonan_informasi.form.error.alamat_required") }}' : '');
addLiveValidation('pekerjaan', 'error-pekerjaan', v => !v ? '{{ __("permohonan_informasi.form.error.pekerjaan_required") }}' : '');
addLiveValidation('rincian_informasi', 'error-rincian-informasi', v => !v ? '{{ __("permohonan_informasi.form.error.rincian_informasi_required") }}' : '');
addLiveValidation('tujuan_penggunaan', 'error-tujuan-penggunaan', v => !v ? '{{ __("permohonan_informasi.form.error.tujuan_penggunaan_required") }}' : '');

document.querySelector('select[name="jenis_kelamin"]').addEventListener('change', function () {
    if (this.value !== '') {
        document.getElementById('error-jenis-kelamin').textContent = '';
    }
});

function addLiveFileValidation(fileId, errorId) {
    const fileInput = document.getElementById(fileId);
    const error = document.getElementById(errorId);

    if (fileInput && error) {
        fileInput.addEventListener('change', () => {
            error.textContent = '';

            if (!fileInput.files.length) {
                error.textContent = '{{ __("permohonan_informasi.form.error.file_required") }}';
            } else {
                const file = fileInput.files[0];
                const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
                const maxSize = 2 * 1024 * 1024; // 2MB

                if (!allowedTypes.includes(file.type)) {
                    error.textContent = '{{ __("permohonan_informasi.form.error.file_format") }}';
                } else if (file.size > maxSize) {
                    error.textContent = '{{ __("permohonan_informasi.form.error.file_size") }}';
                }
            }
        });
    }
}

addLiveFileValidation('ktp_pribadi', 'error-ktp-pribadi');
addLiveFileValidation('akta_notaris', 'error-akta-notaris');
addLiveFileValidation('surat_kuasa', 'error-surat-kuasa');

function addLiveRadioValidation(name, errorId, message) {
    const radios = document.querySelectorAll(`input[name="${name}"]`);
    const error = document.getElementById(errorId);
    radios.forEach(r => r.addEventListener('change', () => {
        if (r.checked) {
            error.textContent = '';
        }
    }));
}

addLiveRadioValidation('cara_memperoleh', 'error-cara-memperoleh');
addLiveRadioValidation('salinan_informasi', 'error-salinan-informasi');
addLiveRadioValidation('cara_mendapatkan', 'error-cara-mendapatkan');

const kategoriSelect = document.getElementById('kategori_permintaan');
const errorKategori = document.getElementById('error-kategori-permintaan');

if (kategoriSelect && errorKategori) {
    kategoriSelect.addEventListener('change', function () {
        if (this.value !== '') {
            errorKategori.textContent = '';
        } else {
            errorKategori.textContent = '{{ __("permohonan_informasi.form.error.kategori_required") }}';
        }
    });

    kategoriSelect.addEventListener('blur', function () {
        if (this.value === '') {
            errorKategori.textContent = '{{ __("permohonan_informasi.form.error.kategori_required") }}';
        }
    });
}

const jenisKelaminSelect = document.querySelector('select[name="jenis_kelamin"]');
const errorJenisKelamin = document.getElementById('error-jenis-kelamin');

if (jenisKelaminSelect && errorJenisKelamin) {
    jenisKelaminSelect.addEventListener('change', function () {
        if (this.value !== '') {
            errorJenisKelamin.textContent = '';
        } else {
            errorJenisKelamin.textContent = '{{ __("permohonan_informasi.form.error.jenis_kelamin_required") }}';
        }
    });

    jenisKelaminSelect.addEventListener('blur', function () {
        if (this.value === '') {
            errorJenisKelamin.textContent = '{{ __("permohonan_informasi.form.error.jenis_kelamin_required") }}';
        }
    });
}
 


</script>
<style>
    .error-message {
        color: red;
        font-size: 14px;
        margin-top: 4px;
    }
    @media (max-width: 768px) {
    .form-container {
        flex-direction: column;
    }

    .form-column {
        width: 100%;
    }
}
</style>
@endsection
