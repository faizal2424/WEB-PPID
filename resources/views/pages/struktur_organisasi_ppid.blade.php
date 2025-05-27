@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Struktur Organisasi PPID</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Struktur Organisasi PPID</h2>
                <img src="{{ asset('img/ppid/struktur-organisasi-ppid.jpg') }}" alt="Struktur Organisasi PPID">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
