@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('sejarah_pemkab.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('sejarah_pemkab.heading') }}</h2>

                @foreach(__('sejarah_pemkab.paragraphs') as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('sejarah_pemkab.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
