@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Prosedur Penyelesaian Sengketa</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Prosedur Penyelesaian Sengketa</h2>
                <?php
                $gambar = 'img/standar-layanan/ALUR_permohonan_penyelesaian_sengketa_informasi.png'; //harus diisi gambar yang sesuai
                $gambar2 = 'img/standar-layanan/alur_ajudikasi__penyelesaian_sengketa.PNG'; //harus diisi gambar yang sesuai
                ?>
                <img src="{{ asset($gambar) }}" alt="Prosedur Penyelesaian Sengketa" width="80%" height="auto"
                    class="img-fluid">
                <img src="{{ asset($gambar2) }}" alt="Prosedur Penyelesaian Sengketa" width="80%" height="auto"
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
