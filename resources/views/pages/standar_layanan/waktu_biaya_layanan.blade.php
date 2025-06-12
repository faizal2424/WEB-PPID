@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('waktu_biaya_layanan.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="info-item align-h2">
                    <i class="fas fa-clock info-icon"></i>
                    <div class="info-text">
                        <h2>{{ __('waktu_biaya_layanan.waktu_judul') }}</h2>
                        <p>{!! nl2br(e(__('waktu_biaya_layanan.waktu_deskripsi'))) !!}</p>
                    </div>
                </div>

                <div class="info-item align-h2">
                    <i class="fas fa-money-bill-wave info-icon"></i>
                    <div class="info-text">
                        <h2>{{ __('waktu_biaya_layanan.biaya_judul') }}</h2>
                        <ol>
                            <li>{{ __('waktu_biaya_layanan.biaya_1') }}</li>
                            <li>{{ __('waktu_biaya_layanan.biaya_2') }}</li>
                            <li>{{ __('waktu_biaya_layanan.biaya_3') }}</li>
                        </ol>
                    </div>
                </div>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('waktu_biaya_layanan.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
