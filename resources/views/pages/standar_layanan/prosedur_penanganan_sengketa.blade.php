@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('prosedur_penanganan_sengketa.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('prosedur_penanganan_sengketa.subjudul') }}</h2>
                @php
                    $gambar = 'img/standar-layanan/ALUR_MEKANISME_FASILITASI_SENGKETA_INFORMASI_PUBLIK_PPID_UTAMA_PEMERINTAH_KABUPATEN_SEMARANG_.PNG';
                @endphp
                <img src="{{ asset($gambar) }}" alt="{{ __('prosedur_penanganan_sengketa.alt') }}" width="80%" height="auto" class="img-fluid">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('prosedur_penanganan_sengketa.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
