@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('laporan_pemkab.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section space-y-8">
                <!-- Konten Utama -->
            <div class="col-lg-9">
                <div class="row g-4">
                    @foreach ([
                        ['label' => 'lkjip', 'url' => 'https://drive.google.com/drive/folders/1vCi9tW7lvEM3J2XAXrDjapB-EvP-JJew', 'icon' => 'fa-clipboard-list'],
                        ['label' => 'lppd', 'url' => 'https://drive.google.com/drive/folders/1a_eVXxFospli7y9CLDB74RkD7572a__Y?usp=drive_link', 'icon' => 'fa-chart-bar'],
                        ['label' => 'ikm', 'url' => 'https://drive.google.com/drive/folders/1Tc0TVd66FMEWp6Xs4pg1j_tO438S0xpc?usp=drive_link', 'icon' => 'fa-smile'],
                        ['label' => 'ppid', 'url' => 'https://drive.google.com/drive/folders/1GKyiBsQEgL6EVqdGWL9pNZPvKBRfo1FK?usp=drive_link', 'icon' => 'fa-shield-alt'],
                        ['label' => 'lkpd', 'url' => 'https://drive.google.com/drive/folders/1IjQ68feNj91Z3IYbcOPuP_Ig8D8XqFSM?usp=drive_link', 'icon' => 'fa-file-alt'],
                        ['label' => 'pengaduan', 'url' => 'https://drive.google.com/drive/folders/1pDLmqnW2diC7Jslj2EtBBuqA-GZJXBcp?usp=drive_link', 'icon' => 'fa-inbox'],
                    ] as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas {{ $item['icon'] }} me-2 text-danger"></i>
                                        <h5 class="card-title mb-0">{{ __('laporan_pemkab.' . $item['label']) }}</h5>
                                    </div>
                                    <div class="mt-auto">
                                        <a href="{{ $item['url'] }}" target="_blank" class="btn btn-danger btn-sm d-flex align-items-center gap-2">
                                            <i class="fas fa-external-link-alt"></i>
                                            {{ __('laporan_pemkab.view') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('laporan_pemkab.news') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>

    </main>
@endsection
