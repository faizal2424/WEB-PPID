@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('prosedur_pengajuan_keberatan.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('prosedur_pengajuan_keberatan.subjudul') }}</h2>
                @php
                    $gambar = 'img/standar-layanan/prosedur-pengajuan-keberatan.png';
                @endphp
                <img src="{{ asset($gambar) }}" alt="{{ __('prosedur_pengajuan_keberatan.alt') }}"
                     width="80%" height="auto" class="img-fluid">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('prosedur_pengajuan_keberatan.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
