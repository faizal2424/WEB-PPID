@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Daftar Organisasi Perangkat Daerah (OPD)</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <h2>Daftar OPD</h2>
            <ol>
                <li>SEKRETARIAT</li>
                <li>SEKRETARIAT DAERAH</li>
                <li>SEKRETARIAT DPRD</li>
                <li>BADAN</li>
                <li>BARENLITBANGDA</li>
                <li>BADAN KEPEGAWAIAN DAN PENGEMBANGAN SDM</li>
                <li>BADAN PENANGGULANGAN BENCANA DAERAH</li>
                <li>BLU RSUD dr. GUNAWAN MANGUNKUSUMO</li>
                <li>BLU RSUD dr. GONDO SUWARNO</li>
                <li>BADAN KEUANGAN DAERAH</li>
                <li>BADAN KESATUAN BANGSA DAN POLITIK</li>
                <li>DINAS</li>
                <li>INSPEKTORAT</li>
                <li>SATPOL PP &amp; DAMKAR</li>
                <li>DINAS ARSIP DAN PERPUSDA</li>
                <li>DINAS LINGKUNGAN HIDUP</li>
                <li>DINAS SOSIAL</li>
                <li>DINAS TENAGA KERJA DAN TRANSMIGRASI</li>
                <li>DINAS PENDIDIKAN, KEBUDAYAAN, PEMUDA DAN OLAHRAGA</li>
                <li>DINAS KESEHATAN</li>
                <li>D P 3 A K B</li>
                <li>D P M P T S P</li>
                <li>DISPERMASDES</li>
                <li>DINAS PEKERJAAN UMUM</li>
                <li>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</li>
                <li>DINAS PERTANIAN, PERIKANAN DAN PANGAN</li>
                <li>DINAS PERHUBUNGAN</li>
                <li>DINAS KOMUNIKASI DAN INFORMATIKA</li>
                <li>DINAS PARIWISATA</li>
                <li>D K U P P</li>
                <li>KECAMATAN</li>
                <li>AMBARAWA</li>
                <li>BANCAK</li>
                <li>BANDUNGAN</li>
                <li>BANYUBIRU</li>
                <li>BAWEN</li>
                <li>BERGAS</li>
                <li>BRINGIN</li>
                <li>GETASAN</li>
                <li>JAMBU</li>
                <li>KALIWUNGU</li>
                <li>PABELAN</li>
                <li>PRINGAPUS</li>
                <li>SUMOWONO</li>
                <li>SURUH</li>
                <li>SUSUKAN</li>
                <li>TENGARAN</li>
                <li>TUNTANG</li>
                <li>UNGARAN BARAT</li>
                <li>UNGARAN TIMUR</li>
            </ol>
        </section>

        <!-- Sidebar Berita -->
        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('partials.sidebar')
        </aside>
    </div>
</main>
@endsection