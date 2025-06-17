@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>{{ __('kanal_layanan_informasi.judul') }}</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <a href="#" target="_blank" class="info-item" aria-label="Telepon">
                <i class="fas fa-phone-alt"></i>
                <div class="info-text">{{ __('kanal_layanan_informasi.telepon') }}</div>
            </a>

            <a href="#" target="_blank" class="info-item" aria-label="Faks">
                <i class="fas fa-fax"></i>
                <div class="info-text">{{ __('kanal_layanan_informasi.faks') }}</div>
            </a>

            <a href="https://mail.google.com/mail/?view=cm&to=ppid@semarangkab.go.id" target="_blank" class="info-item" aria-label="Email">
                <i class="fas fa-envelope"></i>
                <div class="info-text">{{ __('kanal_layanan_informasi.email') }}</div>
            </a>

            <a href="https://webppid.semarangkab.go.id/" target="_blank" class="info-item" aria-label="Website">
                <i class="fas fa-globe"></i>
                <div class="info-text">{{ __('kanal_layanan_informasi.website') }}</div>
            </a>

            <a href="https://www.instagram.com/ppidkabsemarang" target="_blank" class="info-item" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
                <div class="info-text">{{ __('kanal_layanan_informasi.instagram') }}</div>
            </a>

            <a href="https://www.google.com/maps?q=Jl.+Diponegoro+No.+14,+Ungaran,+Jawa+Tengah" target="_blank" class="info-item" aria-label="Alamat">
                <i class="fas fa-map-marker-alt"></i>
                <div class="info-text">{{ __('kanal_layanan_informasi.alamat') }}</div>
            </a>
        </section>

        <!-- Sidebar Berita -->
        <aside class="sidebar-kanan">
            <h2>{{ __('kanal_layanan_informasi.berita') }}</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>
</main>
@endsection
<style>
.info-item {
    text-decoration: none; /* hilangkan underline */
    color: inherit; /* biar warnanya sama dengan teks normal */
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-item:hover {
    text-decoration: underline; /* kalau mau underline saat hover */
}
</style>