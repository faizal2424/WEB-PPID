@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Kanal Pengaduan Resmi</h1>
        </div>

        <div class="container-section">
            <section class="isi-section py-5">
                <div class="container">
                    <div class="row g-4">
                        <!-- SP4N Lapor -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3">
                                            <i class="fas fa-bullhorn fa-lg"></i>
                                        </div>
                                        <h5 class="card-title mb-0">SP4N Lapor!</h5>
                                    </div>
                                    <p class="text-muted small">Sarana aspirasi dan pengaduan masyarakat berbasis online tingkat nasional.</p>
                                    <div class="mt-auto">
                                        <a href="https://www.lapor.go.id/" target="_blank" class="btn btn-outline-danger btn-sm w-100 d-flex justify-content-center align-items-center gap-2">
                                            <i class="fas fa-external-link-alt"></i> Kunjungi SP4N
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- LaporGub -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3">
                                            <i class="fas fa-users fa-lg"></i>
                                        </div>
                                        <h5 class="card-title mb-0">LaporGub!</h5>
                                    </div>
                                    <p class="text-muted small">Platform pelaporan masyarakat untuk Gubernur Jawa Tengah.</p>
                                    <div class="mt-auto">
                                        <a href="https://laporgub.jatengprov.go.id/" target="_blank" class="btn btn-outline-danger btn-sm w-100 d-flex justify-content-center align-items-center gap-2">
                                            <i class="fas fa-external-link-alt"></i> Kunjungi LaporGub
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lapor Bupati -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3">
                                            <i class="fas fa-user-tie fa-lg"></i>
                                        </div>
                                        <h5 class="card-title mb-0">Lapor Bupati</h5>
                                    </div>
                                    <p class="text-muted small">Layanan pelaporan langsung ke Bupati Kabupaten Semarang.</p>
                                    <div class="mt-auto">
                                        <a href="https://www.lapor.go.id/" target="_blank" class="btn btn-outline-danger btn-sm w-100 d-flex justify-content-center align-items-center gap-2">
                                            <i class="fas fa-external-link-alt"></i> Kunjungi Lapor Bupati
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Optional CSS enhancement -->
            <style>
            .hover-shadow:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
                transform: translateY(-2px);
                transition: 0.3s ease-in-out;
            }
            .transition {
                transition: all 0.3s ease-in-out;
            }
            </style>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
