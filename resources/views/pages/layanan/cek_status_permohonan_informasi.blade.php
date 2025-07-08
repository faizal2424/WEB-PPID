@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>{{ __('cek_status_permohonan_informasi.title') }}</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <div class="card shadow-sm border-1" style="max-width: 100%; margin: auto;">
                <div class="card-body">
                    <h5 class="card-title mb-4">{{ __('cek_status_permohonan_informasi.form_title') }}</h5>
                    <form id="form-cek-status" method="POST" action="{{ route('cek-status.submit') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="nik" class="form-label">{{ __('cek_status_permohonan_informasi.nik_label') }}</label>
                            <input type="text" id="nik" name="nik" class="form-control" maxlength="16"
                                placeholder="{{ __('cek_status_permohonan_informasi.nik_placeholder') }}"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="error-message" id="error-nik"></div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="kode_permohonan" class="form-label">{{ __('cek_status_permohonan_informasi.kode_label') }}</label>
                            <input type="text" id="kode_permohonan" name="kode_permohonan" class="form-control"
                                placeholder="{{ __('cek_status_permohonan_informasi.kode_placeholder') }}" maxlength="8">
                            <div class="error-message" id="error-kode_permohonan"></div>
                        </div>

                        <button type="submit" id="btn-submit" class="w-100"
                            style="background-color: #800000; color: white; border: none; padding: 10px 20px; border-radius: 5px;">
                            {{ __('cek_status_permohonan_informasi.button') }}
                        </button>
                    </form>

                    @if (isset($result))
                        <div class="mt-5">
                            <h5>{{ __('cek_status_permohonan_informasi.result_title') }}</h5>
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>{{ __('cek_status_permohonan_informasi.nama') }}</th>
                                            <td>{{ $result['nama'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('cek_status_permohonan_informasi.kode') }}</th>
                                            <td>{{ $result['kode'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('cek_status_permohonan_informasi.nik') }}</th>
                                            <td>{{ $result['nik'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('cek_status_permohonan_informasi.tanggal') }}</th>
                                            <td>{{ \Carbon\Carbon::parse($result['tanggal'])->format('d-m-Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('cek_status_permohonan_informasi.kategori') }}</th>
                                            <td>{{ $result['kategori'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('cek_status_permohonan_informasi.status') }}</th>
                                            <td>
                                                @php
                                                    $status = strtolower($result['status_verifikasi']);
                                                    $badge = match($status) {
                                                        'disetujui' => 'success',
                                                        'ditolak' => 'danger',
                                                        'proses' => 'warning',
                                                        default => 'secondary',
                                                    };
                                                    $catatan = $result['statusAkhir'] ?? '-';
                                                    $tanggal = $result['tanggalStatusAkhir']
                                                        ? \Carbon\Carbon::parse($result['tanggalStatusAkhir'])->translatedFormat('d F Y, H:i')
                                                        : '-';
                                                @endphp
                                                <div class="d-flex flex-column">
                                                    <span class="badge bg-{{ $badge }} px-3 py-2 w-fit" style="max-width: fit-content">
                                                        {{ ucfirst($status) }}
                                                    </span>
                                                    <small class="text-muted mt-1">
                                                        {{ $catatan }} <br>
                                                        <i class="fas fa-clock me-1"></i>{{ $tanggal }}
                                                    </small>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <aside class="sidebar-kanan">
            <h2>{{ __('cek_status_permohonan_informasi.news') }}</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>
</main>

@push('scripts')
<script>
const messages = @json(__('cek_status_permohonan_informasi.validation'));

const nik = document.getElementById('nik');
const kode = document.getElementById('kode_permohonan');
const errorNik = document.getElementById('error-nik');
const errorKode = document.getElementById('error-kode_permohonan');

function validateNik() {
    const nikValue = nik.value.trim();
    errorNik.textContent = '';
    if (!nikValue) {
        errorNik.textContent = messages.nik_required;
        return false;
    } else if (!/^\d{16}$/.test(nikValue)) {
        errorNik.textContent = messages.nik_invalid;
        return false;
    }
    return true;
}

function validateKode() {
    const kodeValue = kode.value.trim();
    errorKode.textContent = '';
    if (!kodeValue) {
        errorKode.textContent = messages.kode_required;
        return false;
    } else if (kodeValue.length > 8) {
        errorKode.textContent = messages.kode_max;
        return false;
    }
    return true;
}

// Live validation saat mengetik atau kehilangan fokus
nik.addEventListener('input', validateNik);
nik.addEventListener('blur', validateNik);

kode.addEventListener('input', validateKode);
kode.addEventListener('blur', validateKode);

// Validasi saat submit
document.getElementById('btn-submit').addEventListener('click', function (e) {
    const isNikValid = validateNik();
    const isKodeValid = validateKode();

    if (!isNikValid || !isKodeValid) {
        e.preventDefault();
    }
});
</script>
@endpush



<style>
    .error-message {
        color: red;
        font-size: 14px;
        margin-top: 4px;
    }
</style>
@endsection
