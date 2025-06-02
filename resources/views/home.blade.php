@extends('layouts.app')
<?php
// echo '<pre>';
// print_r($data_slider);
// echo '</pre>';
// exit();
?>
@section('content')
    <section class="hero" role="region" aria-label="Informasi utama">
        <div class="slider">
            <div class="slides">
                {{-- slider dapat endpoint dari api dengan $data_slider --}}
                @foreach ($data_slider['data'] as $slider)
                    <div class="slide">
                        <img src="<?= $slider['image_source'] ?>" alt="{{ $slider['title'] }}">
                    </div>
                @endforeach
            </div>
            <div class="slider-dots"></div>
        </div>
    </section>
    
    <section class="layanan">
        <h2>Layanan PPID Kabupaten Semarang</h2>
        <div class="layanan-items">
            <a href="{{ url('/informasi-publik/opd') }}" class="layanan-item">
                <img src="img/website/checklist.png" alt="DIP OPD">
                <p>Daftar Infomasi Publik PPID Perangkat Daerah</p>
            </a>
            <a href="{{ url('/informasi-publik/cek-status-permohonan-informasi') }}" class="layanan-item">
                <img src="img/website/search.png" alt="Status Permohonan">
                <p>Cek Status Permohonan Informasi</p>
            </a>
            <a href="{{ url('/informasi-publik/cek-status-pengajuan-keberatan') }}" class="layanan-item">
                <img src="img/website/health-check.png" alt="Status Keberatan">
                <p>Cek Status Pengajuan Keberatan Informasi Publik</p>
            </a>
            <a href="{{ url('/laporan/statistik-layanan-informasi-publik') }}" class="layanan-item">
                <img src="img/website/order-tracking.png" alt="Status Layanan">
                <p>Statistik Layanan Informasi Publik</p>
            </a>
            <a href="{{ url('/informasi-publik/kanal-pengaduan-resmi') }}" class="layanan-item">
                <img src="img/website/web-apps.png" alt="Kanal Pengaduan">
                <p>Kanal Pengaduan Resmi</p>
            </a>
        </div>
    </section>
    <section class="permohonan">
            <h2>Permohonan PPID Kabupaten Semarang</h2>
            <div class="permohonan-items">
                <a href="{{ url('/informasi-publik/permohonan-informasi') }}" class="permohonan-item">
                    <img src="img/website/checklist.png" alt="permohonan-informasi">
                    <p>Form Permohonan Informasi Publik</p>
                </a>
                <a href="{{ url('/informasi-publik/pengajuan-keberatan') }}" class="permohonan-item">
                    <img src="img/website/search.png" alt="Status Permohonan">
                    <p>Form Pengajuan Keberatan</p>
                </a>
            </div>
        </section>
    <section class="satu-data">
        <h2>Satu Data Kabupaten Semarang</h2>
        <div class="satu-data-items">
            <a href="https://data.semarangkab.go.id/satupeta/petadua" target="_blank" class="satu-data-item">
                <img src="img/website/satu-peta.png" alt="Satu Peta">
                <p>Satu Peta</p>
            </a>
            <a href="http://gis.semarangkab.go.id/" target="_blank" class="satu-data-item">
                <img src="img/website/geo-portal.png" alt="Geoportal">
                <p>Geoportal</p>
            </a>
            <a href="https://statistikkominfo.semarangkab.go.id/" target="_blank" class="satu-data-item">
                <img src="img/website/statistik-sektoral.png" alt="Statistik Sektoral">
                <p>Statistik Sektoral</p>
            </a>
            <a href="https://data.semarangkab.go.id/bps" target="_blank" class="satu-data-item">
                <img src="img/website/bps.png" alt="BPS">
                <p>BPS</p>
            </a>
        </div>
    </section>

    <section class="berita">
        <div class="berita-kab-list">
            <h2>BERITA PEMKAB SEMARANG</h2>
            <div class="berita-kab-items">
                @include('components.berita-slider', ['beritaList' => $beritaPemkab])
            </div>
            <div style="text-align: center; margin-top: 10px;">
                <a href="https://main.semarangkab.go.id" target="_blank"
                    style="font-weight: bold; color:navy; text-decoration: none">(
                    Lihat Semua )</a>
            </div>
        </div>
        <div class="berita-ppid-list">
            <h2>BERITA PPID KABUPATEN SEMARANG</h2>
            <div class="berita-ppid-items">
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </div>
            <div style="text-align: center; margin-top: 10px;">
                <a href="{{ url('/berita') }}" style="font-weight: bold; color:navy; text-decoration: none">( Lihat Semua
                    )</a>
            </div>
        </div>

    </section>

    <section class="region-gallery">
        <div class="region-list">
            <h2>WEBSITE TERKAIT</h2>
            <div class="region-items">
                <div class="region-item">
                    <a href="https://main.semarangkab.go.id/" target="_blank">
                        <img src="img/Website/1.png" alt="Logo Pemkab">
                        <p>Kab Semarang</p>
                    </a>
                </div>
                <div class="region-item">
                    <a href="https://diskominfo.semarangkab.go.id/" target="_blank">
                        <img src="img/Website/2.png" alt="Logo Kominfo">
                        <p>Diskominfo</p>
                    </a>
                </div>
                <div class="region-item">
                    <a href="https://data.semarangkab.go.id/" target="_blank">
                        <img src="img/Website/3.png" alt="Logo Satu data">
                        <p>Satu Data</p>
                    </a>
                </div>
                <div class="region-item">
                    <a href="https://jdih.semarangkab.go.id/" target="_blank">
                        <img src="img/Website/4.png" alt="Logo JDIH">
                        <p>JDIH</p>
                    </a>
                </div>
            </div>
        </div>

        <div class="gallery-list">
            <h2>GALERI</h2>
            <div class="gallery-items">
                <div class="gallery-item">
                    <img src="img/website/gallery1.png" alt="Podcast SIP">
                    <p>Podcast Pemkab Semarang</p>
                </div>
                <div class="gallery-item">
                    <img src="img/website/gallery2.png" alt="Video Informasi">
                    <p>Video Informasi Publik</p>
                </div>
                <div class="gallery-item">
                    <img src="img/website/gallery3.png" alt="Kegiatan">
                    <p>Kegiatan Pemkab</p>
                </div>
                <div class="gallery-item">
                    <img src="img/website/gallery4.png" alt="Pelayanan">
                    <p>Layanan Publik</p>
                </div>
            </div>
            <p class="see-all">( Lihat Semua )</p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Slider Functionality
        let slideIndex = 0;
        const slidesContainer = document.querySelector('.slides');
        const totalSlides = document.querySelectorAll('.slide').length;

        function showSlide(index) {
            if (index >= totalSlides) slideIndex = 0;
            if (index < 0) slideIndex = totalSlides - 1;
            const offset = -(slideIndex * (100 / totalSlides)); // Adjust offset based on number of slides
            slidesContainer.style.transform = `translateX(${offset}%)`;
            const dots = document.querySelectorAll('.dot');
            dots.forEach(dot => dot.classList.remove('active'));
            dots[slideIndex].classList.add('active');
            // console.log(`Showing slide ${slideIndex + 1}`); // Debug log
        }

        function nextSlide() {
            slideIndex++;
            showSlide(slideIndex);
        }

        function prevSlide() {
            slideIndex--;
            showSlide(slideIndex);
        }

        function autoSlide() {
            slideIndex++;
            showSlide(slideIndex);
            setTimeout(autoSlide, 5000); // Change slide every 5 seconds
        }


        // Initialize slider
        const slides = document.querySelectorAll('.slide');
        const dotsContainer = document.querySelector('.slider-dots');
        slides.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            dot.addEventListener('click', () => {
                slideIndex = index;
                showSlide(slideIndex);
            });
            dotsContainer.appendChild(dot);
        });
        showSlide(slideIndex);
        setTimeout(autoSlide, 5000);
    </script>
@endpush
