@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Form Pengajuan Keberatan</h1>
    </div>
    <div class="container-section">
        <section class="isi-section">
    <div class="form-layout">
        <div class="form-keberatan">
            <form id="form-keberatan" method="POST" action="{{ route('keberatan.submit') }}" enctype="multipart/form-data">
                @csrf

                <!-- Bagian 1: Cek Permohonan -->
                <div class="form-group">
                    <label for="kode_permohonan">Kode Permohonan*</label>
                    <input type="text" id="kode_permohonan" name="kode_permohonan" maxlength="8" placeholder="Masukan Kode Permohonan Anda" required>
                    <div class="error-message" id="error-kode_permohonan"></div>
                </div>

                <div class="form-group">
                    <label for="nik">NIK*</label>
                    <input type="text" id="nik" name="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <div class="error-message" id="error-nik"></div>
                </div>

                <button type="button" id="btn-cek-permohonan" class="btn-cari" name="cek-permohonan">Cek Data Permohonan</button>
                <input type="hidden" name="permohonan_id" id="permohonan_id">

                <!-- Bagian 2: Form Keberatan -->

                <div id="form-lanjutan" style="display: none;">
                    <div class="form-group">
                        <div class="mb-3">
                            <label for="surat_keberatan" class="form-label fw-semibold">Upload Surat Keberatan <span class="text-danger">*</span></label>

                            <div class="input-group">
                                <input type="file" class="form-control" id="surat_keberatan" name="surat_keberatan" accept=".pdf,.jpg,.jpeg,.png" >
                            </div>

                            <div class="form-text">Format: JPG, PNG, PDF. Maks 2 MB.</div>

                            <!-- Preview Area -->
                            <div id="preview_surat" class="d-none">
                                <img id="surat_preview_img" class="img-thumbnail d-none" style="max-height: 200px;">
                                <iframe id="surat_preview_pdf" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                <p id="surat_filename" class="text-muted small mt-2"></p>
                            </div>
                            <div class="error-message" id="error-surat_keberatan"></div>

                        </div>
                    </div>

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



                    <div class="form-group" >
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
                            <div class="form-group">
                                <div class="mb-3">
                                    <label for="{{ $id }}" class="form-label fw-semibold">Upload {{ $label }} <span class="text-danger">*</span></label>

                                    <div class="input-group">
                                        <input type="file" class="form-control" id="{{ $id }}" name="{{ $id }}" accept=".pdf,.jpg,.jpeg,.png" >
                                    </div>

                                    <div class="form-text">Format: JPG, PNG, PDF. Maks 5 MB.</div>

                                    <!-- Preview Area -->
                                    <div id="preview_{{ $id }}" class="d-none">
                                        <img id="{{ $id }}_preview_img" class="img-thumbnail d-none" style="max-height: 200px;">
                                        <iframe id="{{ $id }}_preview_pdf" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                        <p id="{{ $id }}_filename" class="text-muted small mt-2"></p>
                                    </div>

                                    <div class="error-message" id="error-{{ $id }}"></div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <div class="form-group">
                        <label for="kronologi">Kronologi*</label>
                        <textarea id="kronologi" name="kronologi" placeholder="Masukan Kronologi Keberatan Anda"></textarea>
                        <div class="error-message" id="error-kronologi"></div>
                    </div>

                    <button type="submit" id="btn-submit" class="btn-ajukan">Ajukan Keberatan</button>
                </div>
            </form>
         
        </div>
        </section>
        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>
    </div>
</main>

@push('scripts')
<script>
    // Toggle kuasa
    document.getElementById('dikuasakan').addEventListener('change', function () {
        const isChecked = this.checked;
        document.getElementById('data-kuasa').style.display = isChecked ? 'block' : 'none';
    });


    // Reset error jika ada checkbox yang dicentang
    document.querySelectorAll('input[name="alasan_keberatan[]"]').forEach(cb => {
        cb.addEventListener('change', () => {
            const checked = document.querySelectorAll('input[name="alasan_keberatan[]"]:checked');
            if (checked.length > 0) {
                document.getElementById('error-alasan_keberatan').textContent = '';
            } else {
                document.getElementById('error-alasan_keberatan').textContent = 'Pilih setidaknya satu alasan keberatan.';
            }
        });
    });

document.getElementById('btn-submit').addEventListener('click', function (e) {
    let isValid = true;

    // Reset semua error message
    const errorFields = [
        'error-surat_keberatan',
        'error-alasan_keberatan',
        'error-kronologi',
        'error-nama_kuasa',
        'error-alamat_kuasa',
        'error-identitas_kuasa',
        'error-surat_kuasa'
    ];

    errorFields.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = '';
    });

    // ✅ Validasi kronologi
    const surat_keberatan = document.getElementById('surat_keberatan')?.value.trim();
    if (!surat_keberatan) {
        document.getElementById('error-surat_keberatan').textContent = 'Surat Keberatan wajib diisi.';
        isValid = false;
    }

    // ✅ Validasi checkbox alasan keberatan
    const alasanChecked = document.querySelectorAll('input[name="alasan_keberatan[]"]:checked');
    if (alasanChecked.length === 0) {
        document.getElementById('error-alasan_keberatan').textContent = 'Pilih setidaknya satu alasan keberatan.';
        isValid = false;
    }


    // ✅ Validasi jika dikuasakan
    const isDikuasakan = document.getElementById('dikuasakan')?.checked;
    if (isDikuasakan) {
        const namaKuasa = document.getElementById('nama_kuasa')?.value.trim();
        const alamatKuasa = document.getElementById('alamat_kuasa')?.value.trim();
        const ktpKuasa = document.getElementById('identitas_kuasa')?.files[0];
        const suratKuasa = document.getElementById('surat_kuasa')?.files[0];

        if (!namaKuasa) {
            document.getElementById('error-nama_kuasa').textContent = 'Nama kuasa wajib diisi.';
            isValid = false;
        }

        if (!alamatKuasa) {
            document.getElementById('error-alamat_kuasa').textContent = 'Alamat kuasa wajib diisi.';
            isValid = false;
        }

        if (!ktpKuasa) {
            document.getElementById('error-identitas_kuasa').textContent = 'Upload KTP kuasa wajib.';
            isValid = false;
        }

        if (!suratKuasa) {
            document.getElementById('error-surat_kuasa').textContent = 'Upload Surat Kuasa wajib.';
            isValid = false;
        }
    }
    // ✅ Validasi kronologi
    const kronologi = document.getElementById('kronologi')?.value.trim();
    if (!kronologi) {
        document.getElementById('error-kronologi').textContent = 'Kronologi wajib diisi.';
        isValid = false;
    }
        // Validasi Kode Permohonan maksimal 8 karakter
    const kodePermohonan = document.getElementById('kode_permohonan')?.value.trim();
    if (!kodePermohonan) {
        document.getElementById('error-kode_permohonan').textContent = 'Kode permohonan wajib diisi.';
        isValid = false;
    } else if (kodePermohonan.length > 8) {
        document.getElementById('error-kode_permohonan').textContent = 'Kode permohonan maksimal 8 karakter.';
        isValid = false;
    }
    // ✅ Cegah submit jika tidak valid
    if (!isValid) {
        e.preventDefault();
    }
});


    // Cek permohonan
    document.getElementById('btn-cek-permohonan').addEventListener('click', function () {
        const nik = document.getElementById('nik').value.trim();
        const kode = document.getElementById('kode_permohonan').value.trim();

        // Reset error
        document.getElementById('error-nik').textContent = '';
        document.getElementById('error-kode_permohonan').textContent = '';

            let validCek = true;

            if (!nik) {
                document.getElementById('error-nik').textContent = 'NIK wajib diisi';
                validCek = false;
            }

            if (!kode) {
                document.getElementById('error-kode_permohonan').textContent = 'Kode permohonan wajib diisi';
                validCek = false;
            } else if (kode.length > 8) {
                document.getElementById('error-kode_permohonan').textContent = 'Kode permohonan maksimal 8 karakter';
                validCek = false;
            }

            if (!validCek) return;


        fetch("{{ route('keberatan.cek') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ nik: nik, kode_permohonan: kode })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('permohonan_id').value = data.data.id;
                document.getElementById('btn-cek-permohonan').style.display = 'none';
                document.getElementById('form-lanjutan').style.display = 'block';
                 Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data permohonan ditemukan. Silakan lanjutkan pengisian.',
                    confirmButtonText: 'Lanjutkan'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message || 'Data permohonan tidak ditemukan.'
                });
            }
        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Terjadi kesalahan saat menghubungi server.'
            });
        });
    });

        function handlePreview(inputId, containerId, imgId, pdfId, filenameId) {
        const input = document.getElementById(inputId);
        const previewContainer = document.getElementById(containerId);
        const img = document.getElementById(imgId);
        const pdf = document.getElementById(pdfId);
        const filenameText = document.getElementById(filenameId);
        const errorText = document.getElementById('error-' + inputId);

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
             // ✅ Reset pesan error
             if (errorText) errorText.textContent = '';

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
    // Init
// Init preview semua input
handlePreview('surat_keberatan', 'preview_surat', 'surat_preview_img', 'surat_preview_pdf', 'surat_filename');
handlePreview('identitas_kuasa', 'preview_identitas_kuasa', 'identitas_kuasa_preview_img', 'identitas_kuasa_preview_pdf', 'identitas_kuasa_filename');
handlePreview('surat_kuasa', 'preview_surat_kuasa', 'surat_kuasa_preview_img', 'surat_kuasa_preview_pdf', 'surat_kuasa_filename');

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-keberatan');

    const fields = {
        kode_permohonan: {
            element: document.getElementById('kode_permohonan'),
            errorElement: document.getElementById('error-kode_permohonan'),
            validate: function () {
                const val = this.element.value.trim();
                if (!val) {
                    this.errorElement.textContent = 'Kode Permohonan wajib diisi.';
                    return false;
                } else if (val.length > 8) {
                    this.errorElement.textContent = 'Kode Permohonan maksimal 8 karakter.';
                    return false;
                }
                this.errorElement.textContent = '';
                return true;
            }
        },
        nik: {
            element: document.getElementById('nik'),
            errorElement: document.getElementById('error-nik'),
            validate: function () {
                const val = this.element.value.trim();
                if (!val) {
                    this.errorElement.textContent = 'NIK wajib diisi.';
                    return false;
                } else if (!/^\d{16}$/.test(val)) {
                    this.errorElement.textContent = 'NIK harus 16 digit angka.';
                    return false;
                }
                this.errorElement.textContent = '';
                return true;
            }
        },
        surat_keberatan: {
            element: document.getElementById('surat_keberatan'),
            errorElement: document.getElementById('error-surat_keberatan'),
            validate: function () {
                if (!this.element.files.length) {
                    this.errorElement.textContent = 'Upload Surat Keberatan wajib.';
                    return false;
                }
                const file = this.element.files[0];
                if (file.size > 2 * 1024 * 1024) {
                    this.errorElement.textContent = 'Ukuran Surat Keberatan maksimal 2 MB.';
                    return false;
                }
                this.errorElement.textContent = '';
                return true;
            }
        },
        kronologi: {
            element: document.getElementById('kronologi'),
            errorElement: document.getElementById('error-kronologi'),
            validate: function () {
                const val = this.element.value.trim();
                if (!val) {
                    this.errorElement.textContent = 'Kronologi wajib diisi.';
                    return false;
                }
                this.errorElement.textContent = '';
                return true;
            }
        }
    };

    // Fields data kuasa (optional)
// Fields data kuasa (optional)
const kuasaFields = [
    'nama_kuasa',
    'alamat_kuasa',
    'telepon_kuasa',
    'identitas_kuasa',
    'surat_kuasa'
];

kuasaFields.forEach(id => {
    const el = document.getElementById(id);
    const errorEl = document.getElementById('error-' + id);
    if (el) {
        fields[id] = {
            element: el,
            errorElement: errorEl,
            validate: function () {
                const isKuasa = document.getElementById('dikuasakan').checked;

                if (isKuasa) {
                    if (id === 'telepon_kuasa') {
                const val = el.value.trim();
                if (!val) {
                    errorEl.textContent = 'Nomor WhatsApp wajib diisi.';
                    return false;
                }
                if (!/^08[0-9]{8,13}$/.test(val)) {
                    errorEl.textContent = 'Nomor WhatsApp harus diawali 08 dan panjangnya 10–15 digit angka.';
                    return false;
                }
                errorEl.textContent = '';
                return true;
            }


                    if (el.type === 'file') {
                        if (!el.files.length) {
                            errorEl.textContent = `Upload ${el.name.replace('_', ' ')} wajib diisi.`;
                            return false;
                        }
                        if (el.files[0].size > 5 * 1024 * 1024) {
                            errorEl.textContent = `Ukuran ${el.name.replace('_', ' ')} maksimal 5 MB.`;
                            return false;
                        }
                    } else {
                        if (!el.value.trim()) {
                            errorEl.textContent = `${el.name.replace('_', ' ')} wajib diisi.`;
                            return false;
                        }
                    }
                    errorEl.textContent = '';
                } else {
                    errorEl.textContent = '';
                }
                return true;
            }
        };

        el.addEventListener('input', fields[id].validate.bind(fields[id]));
        if (el.type === 'file') {
            el.addEventListener('change', fields[id].validate.bind(fields[id]));
        }
    }
});


    // Live validation untuk setiap field
    Object.keys(fields).forEach(key => {
        const field = fields[key];
        if (field.element) {
            field.element.addEventListener('input', field.validate.bind(field));
            if (field.element.type === 'file') {
                field.element.addEventListener('change', field.validate.bind(field));
            }
        }
    });
    
    // Submit handler
    document.getElementById('btn-submit').addEventListener('click', function (e) {
        let isValid = true;
        Object.keys(fields).forEach(key => {
            if (!fields[key].validate()) {
                isValid = false;
            }
        });

        // Khusus alasan keberatan (checkbox group)
        const alasanGroup = document.querySelectorAll('input[name="alasan_keberatan[]"]:checked');
        const alasanError = document.getElementById('error-alasan_keberatan');
        if (alasanGroup.length === 0) {
            alasanError.textContent = 'Pilih minimal satu alasan keberatan.';
            isValid = false;
        } else {
            alasanError.textContent = '';
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Toggle data kuasa
    const dikuasakanCheckbox = document.getElementById('dikuasakan');
    if (dikuasakanCheckbox) {
        dikuasakanCheckbox.addEventListener('change', function () {
            const kuasaContainer = document.getElementById('data-kuasa');
            if (this.checked) {
                kuasaContainer.style.display = 'block';
            } else {
                kuasaContainer.style.display = 'none';

                // clear error if kuasa unchecked
                kuasaFields.forEach(id => {
                    const errorEl = document.getElementById('error-' + id);
                    if (errorEl) errorEl.textContent = '';
                });
            }
        });
    }
});

// --- No. WhatsApp ---




</script>
@endpush

<style>
    .container-ppid { padding: 40px; font-family: 'Segoe UI', sans-serif; }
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
    .container-section {
    display: flex;
    gap: 40px;
}
    @media screen and (max-width: 992px) {
        .form-layout { flex-direction: column; }
    }
</style>
@endsection
