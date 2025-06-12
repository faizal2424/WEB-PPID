@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('sop_ppid.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="grid-files">
                    <a href="https://drive.google.com/file/d/1HFVboutDwp0unQdsccH_Buxaeww4ddKg/view?usp=drive_link" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">1</div>
                            <div class="file-name">{{ __('sop_ppid.file_1') }}</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file/d/1P59wrYVI0MQDLGkNOyfUtvbNbcAzrPbZ/view?usp=drive_link" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">2</div>
                            <div class="file-name">{{ __('sop_ppid.file_2') }}</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file/d/1nRIefyHG4WXuLTefoR8ewoqw8aVRuFlj/view?usp=drive_link" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">3</div>
                            <div class="file-name">{{ __('sop_ppid.file_3') }}</div>
                        </div>
                    </a>
                    <a href="https://drive.google.com/file/d/1SGQCs3CLQPti5xO99LKuZB9hMnImwd0q/view?usp=drive_link4" class="file-box" target="_blank">
                        <div class="file-info">
                            <div class="file-number">4</div>
                            <div class="file-name">{{ __('sop_ppid.file_4') }}</div>
                        </div>
                    </a>
                </div>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('sop_ppid.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
