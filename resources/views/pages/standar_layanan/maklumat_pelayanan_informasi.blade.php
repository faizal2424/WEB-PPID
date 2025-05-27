@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Maklumat PPID Kabupaten Semarang</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                {{-- <h2>Maklumat PPID Kabupaten Semarang</h2> --}}
                <?php
                $gambar = 'img/standar-layanan/maklumat-ppid.jpg'; //harus diisi gambar yang sesuai
                $gambar2 = 'img/standar-layanan/maklumat-ppid2.jpg'; //harus diisi gambar yang sesuai
                ?>
                <img src="{{ asset($gambar) }}" alt="Maklumat PPID Kabupaten Semarang" width="80%" height="auto"
                    class="img-fluid">
                <img src="{{ asset($gambar2) }}" alt="Maklumat PPID Kabupaten Semarang" width="80%" height="auto"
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
