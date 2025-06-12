@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('laporan_pemkab.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section space-y-8">
                @foreach ([
                    ['label' => 'lkjip', 'url' => 'https://drive.google.com/drive/folders/1vCi9tW7lvEM3J2XAXrDjapB-EvP-JJew'],
                    ['label' => 'lppd', 'url' => 'https://drive.google.com/drive/folders/1a_eVXxFospli7y9CLDB74RkD7572a__Y?usp=drive_link'],
                    ['label' => 'ikm', 'url' => 'https://drive.google.com/drive/folders/1Tc0TVd66FMEWp6Xs4pg1j_tO438S0xpc?usp=drive_link'],
                    ['label' => 'ppid', 'url' => 'https://drive.google.com/drive/folders/1GKyiBsQEgL6EVqdGWL9pNZPvKBRfo1FK?usp=drive_link'],
                    ['label' => 'lkpd', 'url' => 'https://drive.google.com/drive/folders/1IjQ68feNj91Z3IYbcOPuP_Ig8D8XqFSM?usp=drive_link'],
                    ['label' => 'pengaduan', 'url' => 'https://drive.google.com/drive/folders/1pDLmqnW2diC7Jslj2EtBBuqA-GZJXBcp?usp=drive_link'],
                ] as $item)
                    <div>
                        <h2 class="text-xl font-semibold border-b pb-2 mb-3">{{ __('laporan_pemkab.' . $item['label']) }}</h2>
                        <a href="{{ $item['url'] }}" target="_blank" class="btn btn-danger btn-sm">
                            {{ __('laporan_pemkab.view') }} {{ __('laporan_pemkab.' . $item['label']) }}
                        </a>
                    </div>
                @endforeach
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('laporan_pemkab.news') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
