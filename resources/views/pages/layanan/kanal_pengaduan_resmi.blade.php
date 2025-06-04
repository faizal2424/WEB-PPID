@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Kanal Pengaduan Resmi</h1>
        </div>

        <div class="container-section">
<section class="isi-section space-y-8">
    <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">SP4NLapor!</h2>
        <a href="https://www.lapor.go.id/" target="_blank"
           class="btn btn-danger btn-sm">
           Lihat SP4NLapor!
        </a>
    </div>
        <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">LaporGub!</h2>
        <a href="https://laporgub.jatengprov.go.id/" target="_blank"
           class="btn btn-danger btn-sm">
           Lihat LaporGub!
        </a>
    </div>
        <div>
        <h2 class="text-xl font-semibold border-b pb-2 mb-3">Lapor Bupati</h2>
        <a href="https://main.semarangkab.go.id/surat-warga/" target="_blank"
           class="btn btn-danger btn-sm">
           Lihat Lapor Bupati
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
