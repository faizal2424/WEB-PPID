@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('prosedur_penyelesaian_sengketa.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('prosedur_penyelesaian_sengketa.subjudul') }}</h2>
                @php
                    $gambar1 = 'img/standar-layanan/ALUR_permohonan_penyelesaian_sengketa_informasi.png';
                    $gambar2 = 'img/standar-layanan/alur_ajudikasi__penyelesaian_sengketa.PNG';
                @endphp
                <img src="{{ asset($gambar1) }}" alt="{{ __('prosedur_penyelesaian_sengketa.alt1') }}" width="80%" height="auto" class="img-fluid">
                <img src="{{ asset($gambar2) }}" alt="{{ __('prosedur_penyelesaian_sengketa.alt2') }}" width="80%" height="auto" class="img-fluid">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('prosedur_penyelesaian_sengketa.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
