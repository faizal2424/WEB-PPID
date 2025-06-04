@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Cek Status Permohonan Informasi Publik</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <!-- Card untuk form -->
            <div class="card shadow-sm border-0" style="max-width: 100%; margin: auto;">
                <div class="card-body">
                    <h5 class="card-title mb-4">Form Pencarian Permohonan</h5>
                    <form method="POST" action="">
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
