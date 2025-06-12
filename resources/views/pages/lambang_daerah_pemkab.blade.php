@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('lambang_daerah_pemkab.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('lambang_daerah_pemkab.heading') }}</h2>
                <img src="{{ asset('img/pemkab/lambang-daerah.png') }}" alt="{{ __('lambang_daerah_pemkab.alt') }}">

                <h2>{{ __('lambang_daerah_pemkab.subheading') }}</h2>

                @foreach(__('lambang_daerah_pemkab.paragraphs') as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('lambang_daerah_pemkab.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
