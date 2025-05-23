@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Hari Libur dan Cuti Bersama</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Hari Libur dan Cuti Bersama</h2>
                <?php
                    $gambar = 'img/standar-layanan/.png'; //harus diisi gambar yang sesuai
                ?>
                <img 
                    src="{{ asset($gambar) }}"
                    alt="Hari Libur dan Cuti Bersama"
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
