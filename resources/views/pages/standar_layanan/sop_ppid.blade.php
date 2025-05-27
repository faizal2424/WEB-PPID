@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>SOP PPID</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="grid-files">
                    <a href="https://drive.google.com/file1" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">1</div>
                            <div class="file-name">Standar Operasional Prosedur Pendokumentasian Informasi Publik</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file2" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">2</div>
                            <div class="file-name">Standar Operasional Prosedur Penyusunan Daftar Informasi Publik</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file3" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">3</div>
                            <div class="file-name">Standar Operasional Prosedur Permohonan Informasi Publik</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file4" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">4</div>
                            <div class="file-name">Standar Operasional Uji Konsekuensi Informasi Publik</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file5" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">5</div>
                            <div class="file-name">Standar Operasional Penanganan Keberatan Informasi Publik</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file6" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">6</div>
                            <div class="file-name">Standar Operasional Fasilitasi Keberatan Informasi Publik</div>
                        </div>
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
