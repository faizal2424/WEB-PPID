@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Prosedur Permohonan Informasi</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Prosedur Permohonan Informasi</h2>
                <?php
                    $gambar = 'img/standar-layanan/prosedur-permohonan-informasi.png';
                ?>
                <img 
                    src="{{ asset($gambar) }}"
                    alt="Prosedur Permohonan Informasi"
                    width="80%" 
                    height="auto"
                    class="img-fluid"
                >
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('partials.sidebar')
            </aside>
        </div>
    </main>
@endsection
