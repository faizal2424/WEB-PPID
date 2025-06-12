@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('maklumat_pelayanan_informasi.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                {{-- <h2>{{ __('maklumat_pelayanan_informasi.judul') }}</h2> --}}
                <img src="{{ asset('img/standar-layanan/maklumat-ppid.jpg') }}" alt="{{ __('maklumat_pelayanan_informasi.alt_1') }}"
                    width="80%" height="auto" class="img-fluid">
                <img src="{{ asset('img/standar-layanan/maklumat-ppid2.jpg') }}" alt="{{ __('maklumat_pelayanan_informasi.alt_2') }}"
                    width="80%" height="auto" class="img-fluid">
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('maklumat_pelayanan_informasi.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
