@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>{{ __('keberatan.title') }}</h1>
    </div>
    <div class="container-section">
        <section class="isi-section">
    <div class="form-layout">
        <div class="form-keberatan">
            <form id="form-keberatan" method="POST" action="{{ route('keberatan.submit') }}" enctype="multipart/form-data">
                @csrf

                <!-- Bagian 1: Cek Permohonan -->
                <div class="form-group">
                    <label for="kode_permohonan">{{ __('keberatan.form.kode_permohonan') }}*</label>
                    <input type="text" id="kode_permohonan" name="kode_permohonan" maxlength="8" placeholder="{{ __('keberatan.form.placeholder.kode_permohonan') }}" required>
                    <div class="error-message" id="error-kode_permohonan"></div>
                </div>

                <div class="form-group">
                    <label for="nik">{{ __('keberatan.form.nik') }}*</label>
                    <input type="text" id="nik" name="nik" placeholder="{{ __('keberatan.form.placeholder.nik') }}" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <div class="error-message" id="error-nik"></div>
                </div>

                <button type="button" id="btn-cek-permohonan" class="btn-cari" name="cek-permohonan">
                    {{ __('keberatan.form.cek_data_permohonan') }}
                </button>
                <input type="hidden" name="permohonan_id" id="permohonan_id">

                <!-- Bagian 2: Form Keberatan -->

                <div id="form-lanjutan" style="display: none;">
                    <div class="form-group">
                        <div class="mb-3">
                            <label for="surat_keberatan" class="form-label fw-semibold">
                                {{ __('keberatan.form.upload_surat_keberatan') }} <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <input type="file" class="form-control" id="surat_keberatan" name="surat_keberatan" accept=".pdf,.jpg,.jpeg,.png" >
                            </div>

                            <div class="form-text">
                                {{ __('keberatan.form.format_surat_keberatan') }}
                            </div>

                            <div id="preview_surat" class="d-none">
                                <img id="surat_preview_img" class="img-thumbnail d-none" style="max-height: 200px;">
                                <iframe id="surat_preview_pdf" class="d-none" style="width: 100%; height: 300px;"></iframe>
                                <p id="surat_filename" class="text-muted small mt-2"></p>
                            </div>
                            <div class="error-message" id="error-surat_keberatan"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>{{ __('keberatan.form.alasan_keberatan') }}*</label>
                        <div class="checkbox-group">
                            @foreach(__('keberatan.alasan_list') as $alasan)
                                <label>
                                    <input type="checkbox" name="alasan_keberatan[]" value="{{ $alasan }}">
                                    {{ $alasan }}
                                </label>
                            @endforeach
                        </div>
                        <div class="error-message" id="error-alasan_keberatan"></div>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="hidden" name="dikuasakan" value="0">
                            <input type="checkbox" id="dikuasakan" name="dikuasakan" value="1">
                            {{ __('keberatan.form.dikuasakan') }}
                        </label>
                    </div>

                    <div id="data-kuasa" style="display: none;">
                        @foreach ([
                            'nama_kuasa' => __('keberatan.form.nama_kuasa'),
                            'alamat_kuasa' => __('keberatan.form.alamat_kuasa'),
                            'telepon_kuasa' => __('keberatan.form.telepon_kuasa')
                        ] as $id => $label)
                            <div class="form-group">
                                <label for="{{ $id }}">{{ $label }}</label>
                                @if(str_contains($id, 'alamat'))
                                    <textarea id="{{ $id }}" name="{{ $id }}" placeholder="{{ __('keberatan.form.placeholder.' . $id) }}"></textarea>
                                @else
                                    <input type="text" id="{{ $id }}" name="{{ $id }}" placeholder="{{ __('keberatan.form.placeholder.' . $id) }}">
                                @endif
                                <div class="error-message" id="error-{{ $id }}"></div>
                            </div>
                        @endforeach

                        @foreach ([
                            'identitas_kuasa' => __('keberatan.form.identitas_kuasa'),
                            'surat_kuasa' => __('keberatan.form.surat_kuasa')
                        ] as $id => $label)
                            <div class="form-group">
                                <div class="mb-3">
                                    <label for="{{ $id }}" class="form-label fw-semibold">
                                        {{ __('keberatan.form.upload_surat_keberatan') }} <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <input type="file" class="form-control" id="{{ $id }}" name="{{ $id }}" accept=".pdf,.jpg,.jpeg,.png" >
                                    </div>

                                    <div class="form-text">
                                        {{ __('keberatan.form.format_surat_keberatan') }}
                                    </div>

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
                        <label for="kronologi">{{ __('keberatan.form.kronologi') }}*</label>
                        <textarea id="kronologi" name="kronologi" placeholder="{{ __('keberatan.form.placeholder.kronologi') }}"></textarea>
                        <div class="error-message" id="error-kronologi"></div>
                    </div>

                    <button type="submit" id="btn-submit" class="btn-ajukan">
                        {{ __('keberatan.form.submit') }}
                    </button>
                </div>
            </form>
        </div>
        </section>
        <aside class="sidebar-kanan">
            <h2>{{ __('keberatan.form.berita') }}</h2>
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
            document.getElementById('error-alasan_keberatan').textContent = "{{ __('keberatan.error.alasan_required') }}";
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
        'error-surat_kuasa',
        'error-kode_permohonan'
    ];

    errorFields.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = '';
    });

    // ✅ Validasi surat keberatan
    const surat_keberatan = document.getElementById('surat_keberatan')?.value.trim();
    if (!surat_keberatan) {
        document.getElementById('error-surat_keberatan').textContent = "{{ __('keberatan.error.surat_keberatan_required') }}";
        isValid = false;
    }

    // ✅ Validasi checkbox alasan keberatan
    const alasanChecked = document.querySelectorAll('input[name="alasan_keberatan[]"]:checked');
    if (alasanChecked.length === 0) {
        document.getElementById('error-alasan_keberatan').textContent = "{{ __('keberatan.error.alasan_required') }}";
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
            document.getElementById('error-nama_kuasa').textContent = "{{ __('keberatan.error.nama_kuasa_required') }}";
            isValid = false;
        }

        if (!alamatKuasa) {
            document.getElementById('error-alamat_kuasa').textContent = "{{ __('keberatan.error.alamat_kuasa_required') }}";
            isValid = false;
        }

        if (!ktpKuasa) {
            document.getElementById('error-identitas_kuasa').textContent = "{{ __('keberatan.error.identitas_kuasa_required') }}";
            isValid = false;
        }

        if (!suratKuasa) {
            document.getElementById('error-surat_kuasa').textContent = "{{ __('keberatan.error.surat_kuasa_required') }}";
            isValid = false;
        }
    }

    // ✅ Validasi kronologi
    const kronologi = document.getElementById('kronologi')?.value.trim();
    if (!kronologi) {
        document.getElementById('error-kronologi').textContent = "{{ __('keberatan.error.kronologi_required') }}";
        isValid = false;
    }

    // ✅ Validasi Kode Permohonan
    const kodePermohonan = document.getElementById('kode_permohonan')?.value.trim();
    if (!kodePermohonan) {
        document.getElementById('error-kode_permohonan').textContent = "{{ __('keberatan.error.kode_permohonan_required') }}";
        isValid = false;
    } else if (kodePermohonan.length > 8) {
        document.getElementById('error-kode_permohonan').textContent = "{{ __('keberatan.error.kode_permohonan_max') }}";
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
        document.getElementById('error-nik').textContent = "{{ __('keberatan.error.nik_required') }}";
        validCek = false;
    }

    if (!kode) {
        document.getElementById('error-kode_permohonan').textContent = "{{ __('keberatan.error.kode_permohonan_required') }}";
        validCek = false;
    } else if (kode.length > 8) {
        document.getElementById('error-kode_permohonan').textContent = "{{ __('keberatan.error.kode_permohonan_max') }}";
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
                title: "{{ __('keberatan.swal.success_title') }}",
                text: "{{ __('keberatan.error.data_found') }}",
                confirmButtonText: "{{ __('keberatan.swal.continue') }}"
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: "{{ __('keberatan.swal.error_title') }}",
                text: data.message || "{{ __('keberatan.error.data_not_found') }}"
            });
        }
    })
    .catch(() => {
        Swal.fire({
            icon: 'error',
            title: "{{ __('keberatan.swal.oops') }}",
            text: "{{ __('keberatan.error.server_error') }}"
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
        filenameText.textContent = "{{ __('keberatan.form.upload_surat_keberatan') }}: " + file.name;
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
            filenameText.textContent = "{{ __('keberatan.error.file_not_supported') }}";
        }
    });
}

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
                    this.errorElement.textContent = "{{ __('keberatan.error.kode_permohonan_required') }}";
                    return false;
                } else if (val.length > 8) {
                    this.errorElement.textContent = "{{ __('keberatan.error.kode_permohonan_max') }}";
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
                    this.errorElement.textContent = "{{ __('keberatan.error.nik_required') }}";
                    return false;
                } else if (!/^\d{16}$/.test(val)) {
                    this.errorElement.textContent = "{{ __('keberatan.error.nik_format') }}";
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
                    this.errorElement.textContent = "{{ __('keberatan.error.surat_keberatan_required') }}";
                    return false;
                }
                const file = this.element.files[0];
                if (file.size > 2 * 1024 * 1024) {
                    this.errorElement.textContent = "{{ __('keberatan.error.surat_keberatan_size') }}";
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
                    this.errorElement.textContent = "{{ __('keberatan.error.kronologi_required') }}";
                    return false;
                }
                this.errorElement.textContent = '';
                return true;
            }
        }
    };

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
                                errorEl.textContent = "{{ __('keberatan.error.telepon_kuasa_required') }}";
                                return false;
                            }
                            if (!/^08[0-9]{8,13}$/.test(val)) {
                                errorEl.textContent = "{{ __('keberatan.error.telepon_kuasa_format') }}";
                                return false;
                            }
                            errorEl.textContent = '';
                            return true;
                        }

                        if (el.type === 'file') {
                            if (!el.files.length) {
                                if (id === 'identitas_kuasa') {
                                    errorEl.textContent = "{{ __('keberatan.error.identitas_kuasa_required') }}";
                                } else if (id === 'surat_kuasa') {
                                    errorEl.textContent = "{{ __('keberatan.error.surat_kuasa_required') }}";
                                } else {
                                    errorEl.textContent = "{{ __('keberatan.error.file_not_supported') }}";
                                }
                                return false;
                            }
                            if (el.files[0].size > 5 * 1024 * 1024) {
                                if (id === 'identitas_kuasa') {
                                    errorEl.textContent = "{{ __('keberatan.error.identitas_kuasa_size') }}";
                                } else if (id === 'surat_kuasa') {
                                    errorEl.textContent = "{{ __('keberatan.error.surat_kuasa_size') }}";
                                } else {
                                    errorEl.textContent = "{{ __('keberatan.error.file_not_supported') }}";
                                }
                                return false;
                            }
                        } else {
                            if (!el.value.trim()) {
                                if (id === 'nama_kuasa') {
                                    errorEl.textContent = "{{ __('keberatan.error.nama_kuasa_required') }}";
                                } else if (id === 'alamat_kuasa') {
                                    errorEl.textContent = "{{ __('keberatan.error.alamat_kuasa_required') }}";
                                } else {
                                    errorEl.textContent = "{{ __('keberatan.error.file_not_supported') }}";
                                }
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
            alasanError.textContent = "{{ __('keberatan.error.alasan_required') }}";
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
