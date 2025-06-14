@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Cek Status Permohonan Informasi Publik</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <!-- Card untuk form -->
            <div class="card shadow-sm border-1" style="max-width: 100%; margin: auto;">
                <div class="card-body">
                    <h5 class="card-title mb-4">Form Pencarian Permohonan</h5>
                    <form method="POST" action="{{ route('cek-status.submit') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="nik" class="form-label">NIK/No.Identitas</label>
                            <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukan NIK/No.Identitas" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="kode_permohonan" class="form-label">Kode Permohonan</label>
                            <input type="text" id="kode_permohonan" name="kode_permohonan" class="form-control" placeholder="Masukan Kode Permohonan" required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Cek Status Permohonan</button>
                    </form>

                    @if (isset($result))
                        <div class="mt-5">
                            <h5>Hasil Pencarian Permohonan</h5>
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>Nama Pemohon</th>
                                            <td>{{ $result['nama'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Kode Permohonan</th>
                                            <td>{{ $result['kode'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>NIK</th>
                                            <td>{{ $result['nik'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Permohonan</th>
                                            <td>{{ \Carbon\Carbon::parse($result['tanggal'])->format('d-m-Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Kategori Permohonan</th>
                                            <td>{{ $result['kategori'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status Permohonan</th>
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

        <!-- Sidebar Berita -->
        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>
</main>
@endsection
