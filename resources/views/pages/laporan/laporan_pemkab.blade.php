@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Laporan Pemerintah Kabupaten Semarang</h1>
        </div>

        <div class="container-section">
<section class="isi-section space-y-8">
    <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">LKjIP</h2>
        <a href="https://drive.google.com/drive/folders/1vCi9tW7lvEM3J2XAXrDjapB-EvP-JJew" target="_blank"
           class="btn btn-danger btn-sm">
            Lihat LKjIP
        </a>
    </div>

    <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">LPPD</h2>
        <a href="https://drive.google.com/drive/folders/1a_eVXxFospli7y9CLDB74RkD7572a__Y?usp=drive_link" target="_blank"
          class="btn btn-danger btn-sm">
            Lihat LPPD
        </a>
    </div>

    <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">IKM</h2>
        <a href="https://drive.google.com/drive/folders/1Tc0TVd66FMEWp6Xs4pg1j_tO438S0xpc?usp=drive_link" target="_blank"
           class="btn btn-danger btn-sm">
            Lihat IKM
        </a>
    </div>

    <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">Laporan PPID</h2>
        <a href="https://drive.google.com/drive/folders/1GKyiBsQEgL6EVqdGWL9pNZPvKBRfo1FK?usp=drive_link" target="_blank"
          class="btn btn-danger btn-sm">
            Lihat Laporan PPID
        </a>
    </div>

    <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">LKPD</h2>
        <a href="https://drive.google.com/drive/folders/1IjQ68feNj91Z3IYbcOPuP_Ig8D8XqFSM?usp=drive_link" target="_blank"
          class="btn btn-danger btn-sm">
            Lihat LKPD
        </a>
    </div>

    <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">Pengaduan</h2>
        <a href="https://drive.google.com/drive/folders/1pDLmqnW2diC7Jslj2EtBBuqA-GZJXBcp?usp=drive_link" target="_blank"
          class="btn btn-danger btn-sm">
            Lihat Pengaduan
        </a>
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
