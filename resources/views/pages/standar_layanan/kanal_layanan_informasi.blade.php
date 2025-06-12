@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('kanal_layanan_informasi.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div class="info-text">{{ __('kanal_layanan_informasi.telepon') }}</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-fax"></i>
                    <div class="info-text">{{ __('kanal_layanan_informasi.faks') }}</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div class="info-text">{{ __('kanal_layanan_informasi.email') }}</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-globe"></i>
                    <div class="info-text">{{ __('kanal_layanan_informasi.website') }}</div>
                </div>

                <div class="info-item">
                    <i class="fab fa-instagram"></i>
                    <div class="info-text">{{ __('kanal_layanan_informasi.instagram') }}</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="info-text">{{ __('kanal_layanan_informasi.alamat') }}</div>
                </div>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('kanal_layanan_informasi.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
