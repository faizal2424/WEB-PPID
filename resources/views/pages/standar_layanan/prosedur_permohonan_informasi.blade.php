@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('prosedur_permohonan_informasi.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('prosedur_permohonan_informasi.subjudul') }}</h2>
                @php
                    $gambar = 'img/standar-layanan/prosedur-permohonan-informasi.png';
                @endphp
                <img src="{{ asset($gambar) }}" alt="{{ __('prosedur_permohonan_informasi.alt') }}"
                     width="80%" height="auto" class="img-fluid">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('prosedur_permohonan_informasi.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
