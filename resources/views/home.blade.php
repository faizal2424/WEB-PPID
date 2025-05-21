@extends('layouts.app')

@section('content')
    <main>
        <section class="hero" role="region" aria-label="Informasi utama">
            <div class="slider">
                <div class="slides">
                    <div class="slide">
                        <img src="{{ asset('img/slider/slider1.png') }}" alt="Slider Image 1">
                        <img src="{{ asset('img/slider/slider2.png') }}" alt="Slider Image 2">
                        <img src="{{ asset('img/slider/slider3.png') }}" alt="Slider Image 3">
                    </div>
                </div>
                <div class="slider-dots"></div>
            </div>
        </section>

        <section class="layanan">
            <h2>Layanan PPID Kabupaten Semarang</h2>
            <div class="layanan-items">
                <a href="#" class="layanan-item">
                    <img src="img/website/checklist.png" alt="DIP OPD">
                    <p>Daftar Infomasi Publik PPID Perangkat Daerah</p>
                </a>
                <a href="#" class="layanan-item">
                    <img src="img/website/search.png" alt="Status Permohonan">
                    <p>Cek Status Permohonan Informasi</p>
                </a>
                <a href="#" class="layanan-item">
                    <img src="img/website/health-check.png" alt="Status Keberatan">
                    <p>Cek Status Pengajuan Keberatan Informasi Publik</p>
                </a>
                <a href="#" class="layanan-item">
                    <img src="img/website/order-tracking.png" alt="Status Layanan">
                    <p>Status Layanan Informasi Publik</p>
                </a>
                <a href="#" class="layanan-item">
                    <img src="img/website/web-apps.png" alt="Kanal Pengaduan">
                    <p>Kanal Pengaduan Resmi</p>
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
                    <script type="text/javascript" src="//gpr.acehprov.go.id/gpr-aceh.js"></script>
                    <div id="widget-gpr-aceh"></div>
                </div>
            </div>
            <div class="berita-ppid-list">
                <h2>BERITA PPID KABUPATEN SEMARANG</h2>
                <div class="berita-ppid-items">
                    <script type="text/javascript" src="https://widget.kominfo.go.id/gpr-widget-kominfo.min.js"></script>
                    <div id="gpr-kominfo-widget-container"></div>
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
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let slideIndex = 0;
            const slidesContainer = document.querySelector('.slides');
            const slides = document.querySelectorAll('.slide');
            const totalSlides = slides.length;
            const dotsContainer = document.querySelector('.slider-dots');

            // Create dots
            slides.forEach((_, index) => {
                const dot = document.createElement('div');
                dot.classList.add('dot');
                dot.addEventListener('click', () => {
                    slideIndex = index;
                    showSlide(slideIndex);
                });
                dotsContainer.appendChild(dot);
            });

            function showSlide(index) {
                if (index >= totalSlides) slideIndex = 0;
                if (index < 0) slideIndex = totalSlides - 1;
                const offset = -(slideIndex * 100);
                slidesContainer.style.transform = `translateX(${offset}%)`;
                const dots = document.querySelectorAll('.dot');
                dots.forEach(dot => dot.classList.remove('active'));
                if (dots[slideIndex]) dots[slideIndex].classList.add('active');
            }

            function autoSlide() {
                slideIndex++;
                showSlide(slideIndex);
                setTimeout(autoSlide, 2000);
            }

            showSlide(slideIndex);
            setTimeout(autoSlide, 2000);
        });
    </script>
@endpush
