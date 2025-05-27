@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Prosedur Pengajuan Keberatan</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Prosedur Pengajuan Keberatan</h2>
                <?php
                $gambar = 'img/standar-layanan/prosedur-pengajuan-keberatan.png';
                ?>
                <img src="{{ asset($gambar) }}" alt="Prosedur Pengajuan Keberatan" width="80%" height="auto"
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
