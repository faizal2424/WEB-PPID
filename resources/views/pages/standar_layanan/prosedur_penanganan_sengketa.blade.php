@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Prosedur Penanganan Sengketa</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Prosedur Penanganan Sengketa</h2>
                <?php
                $gambar = 'img/standar-layanan/ALUR_MEKANISME_FASILITASI_SENGKETA_INFORMASI_PUBLIK_PPID_UTAMA_PEMERINTAH_KABUPATEN_SEMARANG_.PNG'; //harus diisi gambar yang sesuai
                ?>
                <img src="{{ asset($gambar) }}" alt="Prosedur Penanganan Sengketa" width="80%" height="auto"
                    class="img-fluid">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
