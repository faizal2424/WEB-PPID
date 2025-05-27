@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Kanal Layanan Informasi</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div class="info-text">(024) 123 4567</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-fax"></i>
                    <div class="info-text">(024) 123 4568</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div class="info-text">ppid@semarangkab.go.id</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-globe"></i>
                    <div class="info-text">webppid.semarangkab.go.id</div>
                </div>

                <div class="info-item">
                    <i class="fab fa-instagram"></i>
                    <div class="info-text">@ppidkabsemarang</div>
                </div>

                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="info-text">
                        {{-- Ruangan Layanan Informasi Publik<br> --}}
                        Jl. Diponegoro No. 14, Ungaran, Jawa Tengah
                    </div>
                </div>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
