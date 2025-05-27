@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Waktu dan Biaya Layanan</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="info-item align-h2">
                    <i class="fas fa-clock info-icon"></i>
                    <div class="info-text">
                        <h2>Waktu Pelayanan Informasi Publik</h2>
                        <p>
                            Senin - Kamis : 07:30 WIB s/d 15:00 WIB<br>
                            Jumat : 08:00 WIB s/d 11:00 WIB
                        </p>
                        <p><strong>Istirahat</strong><br>
                            (Senin - Kamis 12:00 WIB - 13:00 WIB)<br>
                    </div>
                </div>

                <div class="info-item align-h2">
                    <i class="fas fa-money-bill-wave info-icon"></i>
                    <div class="info-text">
                        <h2>Biaya Pelayanan Informasi Publik</h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua…:</p>
                        <ol>
                            <li>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua… <em>(lorem ipsum)</em></li>
                            <li>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua… <em>(lorem ipsum)</em></li>
                            <li>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua… <em>(lorem ipsum)</em></li>
                        </ol>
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
