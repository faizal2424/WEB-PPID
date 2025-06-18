@extends('layouts.app')

@section('content')
<section class="hero" role="region" aria-label="{{ __('messages.main_information') }}">
    <div class="slider">
        <div class="slides">
            @foreach ($data_slider['data'] as $slider)
                <div class="slide">
                    <img src="{{ $slider['image_source'] }}" alt="{{ $slider['title'] }}">
                </div>
            @endforeach
        </div>
        <div class="slider-dots"></div>
    </div>
</section>

<section class="layanan">
    <h2>{{ __('messages.ppid_services') }}</h2>
    <div class="layanan-items">
        <a href="{{ url('/daftar-informasi-publik-ppid-opd') }}" class="layanan-item">
            <img src="img/website/checklist2.png" alt="DIP OPD">
            <p>{{ __('messages.public_info_list') }}</p>
        </a>
        <a href="{{ url('/cek-status-permohonan') }}" class="layanan-item">
            <img src="img/website/search.png" alt="Status Permohonan">
            <p>{{ __('messages.check_request_status') }}</p>
        </a>
        <a href="{{ url('/cek-status-pengajuan-keberatan') }}" class="layanan-item">
            <img src="img/website/health-check.png" alt="Status Keberatan">
            <p>{{ __('messages.check_objection_status') }}</p>
        </a>
        <a href="{{ url('/laporan/statistik-layanan-informasi-publik') }}" class="layanan-item">
            <img src="img/website/order-tracking.png" alt="Status Layanan">
            <p>{{ __('messages.public_service_stats') }}</p>
        </a>
        <a href="{{ url('/layanan/kanal-pengaduan-resmi') }}" class="layanan-item">
            <img src="img/website/web-apps.png" alt="Kanal Pengaduan">
            <p>{{ __('messages.official_complaint_channel') }}</p>
        </a>
    </div>
</section>

<section class="permohonan">
    <h2>{{ __('messages.ppid_requests') }}</h2>
    <div class="permohonan-items">
        <a href="{{ url('/layanan/permohonan-informasi') }}" class="permohonan-item">
            <img src="img/website/checklist.png" alt="permohonan-informasi">
            <p>{{ __('messages.form_permohonan_informasi') }}</p>
        </a>
        <a href="{{ url('/layanan/pengajuan-keberatan') }}" class="permohonan-item">
            <img src="img/website/keberatan.png" alt="Status Permohonan">
            <p>{{ __('messages.form_pengajuan_keberatan') }}</p>
        </a>
    </div>
</section>

<section class="satu-data">
    <h2>{{ __('messages.satu_data_title') }}</h2>
    <div class="satu-data-items">
        <a href="https://data.semarangkab.go.id/satupeta/petadua" target="_blank" class="satu-data-item">
            <img src="img/website/satu-peta.png" alt="Satu Peta">
            <p>{{ __('messages.satu_peta') }}</p>
        </a>
        <a href="http://gis.semarangkab.go.id/" target="_blank" class="satu-data-item">
            <img src="img/website/geo-portal.png" alt="Geoportal">
            <p>{{ __('messages.geoportal') }}</p>
        </a>
        <a href="https://statistikkominfo.semarangkab.go.id/" target="_blank" class="satu-data-item">
            <img src="img/website/statistik-sektoral.png" alt="Statistik Sektoral">
            <p>{{ __('messages.statistik_sektoral') }}</p>
        </a>
        <a href="https://data.semarangkab.go.id/bps" target="_blank" class="satu-data-item">
            <img src="img/website/bps.png" alt="BPS">
            <p>{{ __('messages.bps') }}</p>
        </a>
    </div>
</section>

<section class="berita">
    <div class="berita-kab-list">
        <h2>{{ __('messages.berita_pemkab') }}</h2>
        <div class="berita-kab-items">
            @include('components.berita-slider', ['beritaList' => $beritaPemkab])
        </div>
    </div>
    <div class="berita-ppid-list">
        <h2>{{ __('messages.berita_ppid') }}</h2>
        <div class="berita-ppid-items">
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </div>
    </div>
</section>

<section class="region-gallery">
    <div class="region-list">
        <h2>{{ __('messages.website_terkait') }}</h2>
        <div class="region-items">
            <div class="region-item">
                <a href="https://main.semarangkab.go.id/" target="_blank">
                    <img src="img/Website/1.png" alt="Logo Pemkab">
                    <p>{{ __('messages.kab_semarang') }}</p>
                </a>
            </div>
            <div class="region-item">
                <a href="https://diskominfo.semarangkab.go.id/" target="_blank">
                    <img src="img/Website/2.png" alt="Logo Kominfo">
                    <p>{{ __('messages.diskominfo') }}</p>
                </a>
            </div>
            <div class="region-item">
                <a href="https://data.semarangkab.go.id/" target="_blank">
                    <img src="img/Website/3.png" alt="Logo Satu data">
                    <p>{{ __('messages.satu_data') }}</p>
                </a>
            </div>
            <div class="region-item">
                <a href="https://jdih.semarangkab.go.id/" target="_blank">
                    <img src="img/Website/4.png" alt="Logo JDIH">
                    <p>{{ __('messages.jdih') }}</p>
                </a>
            </div>
        </div>
    </div>

    @php
    $agendaList = $agendaKegiatan ?? []; // pastikan variabel ini dari controller
    @endphp

    <div class="gallery-list">
        <h2>{{ __('messages.gallery') }}</h2>
        <div class="gallery-items">
            @foreach($agendaList as $item)
                @php
                 $item['slug'] = Str::slug($item['judul'], '-');
                    $thumbnail = count($item['fotos']) > 0
                        ? route('preview.thumbnail', ['path' => $item['fotos'][0]['file_path']])
                        : asset('img/no-photo.png');
                    $caption = $item['judul'] ?? 'Kegiatan';
                @endphp
                <div class="gallery-item">
                    @if (isset($item['slug']))
                        <a href="{{ route('agenda.show', ['slug' =>  $item['slug']]) }}">
                            <img src="{{ $thumbnail }}" alt="{{ $caption }}">
                        </a>
                    @endif
                    <p>{{ $caption }}</p>
                </div>
            @endforeach

        </div>
        <p class="see-all">
            ( <a href="{{ route('agenda.index') }}" style=" color: #fff; text-decoration: none;">
                {{ __('messages.see_all') }}
            </a>  )
        </p>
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
