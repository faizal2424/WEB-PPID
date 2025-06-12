@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('struktur_organisasi_ppid.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('struktur_organisasi_ppid.heading') }}</h2>
                <img src="{{ asset('img/ppid/struktur-organisasi-ppid.jpg') }}" alt="{{ __('struktur_organisasi_ppid.alt') }}">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('struktur_organisasi_ppid.news_title') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
