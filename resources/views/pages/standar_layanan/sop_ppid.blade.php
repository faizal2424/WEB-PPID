@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>SOP PPID</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="grid-files">
                    <a href="https://drive.google.com/file/d/1HFVboutDwp0unQdsccH_Buxaeww4ddKg/view?usp=drive_link" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">1</div>
                            <div class="file-name">SK SOP PIP</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file/d/1P59wrYVI0MQDLGkNOyfUtvbNbcAzrPbZ/view?usp=drive_link" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">2</div>
                            <div class="file-name">SK SOP Maklumat Pelayanan</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file/d/1nRIefyHG4WXuLTefoR8ewoqw8aVRuFlj/view?usp=drive_link" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">3</div>
                            <div class="file-name">SOP Pemeriksaan Akurasi Penyampaian Informasi Publik PPID</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file/d/1SGQCs3CLQPti5xO99LKuZB9hMnImwd0q/view?usp=drive_link4" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">4</div>
                            <div class="file-name">SK SOP Akurasi Penyampaian Informasi Publik</div>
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
