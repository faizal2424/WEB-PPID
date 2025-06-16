@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('kanal_pengaduan_resmi.title') }}</h1>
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
                                        <h5 class="card-title mb-0">{{ __('kanal_pengaduan_resmi.sp4n_title') }}</h5>
                                    </div>
                                    <p class="text-muted small">{{ __('kanal_pengaduan_resmi.sp4n_desc') }}</p>
                                    <div class="mt-auto">
                                        <a href="https://www.lapor.go.id/" target="_blank" class="btn btn-outline-danger btn-sm w-100 d-flex justify-content-center align-items-center gap-2">
                                            <i class="fas fa-external-link-alt"></i> {{ __('kanal_pengaduan_resmi.visit_sp4n') }}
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
                                        <h5 class="card-title mb-0">{{ __('kanal_pengaduan_resmi.laporgub_title') }}</h5>
                                    </div>
                                    <p class="text-muted small">{{ __('kanal_pengaduan_resmi.laporgub_desc') }}</p>
                                    <div class="mt-auto">
                                        <a href="https://laporgub.jatengprov.go.id/" target="_blank" class="btn btn-outline-danger btn-sm w-100 d-flex justify-content-center align-items-center gap-2">
                                            <i class="fas fa-external-link-alt"></i> {{ __('kanal_pengaduan_resmi.visit_laporgub') }}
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
                                        <h5 class="card-title mb-0">{{ __('kanal_pengaduan_resmi.laporbupati_title') }}</h5>
                                    </div>
                                    <p class="text-muted small">{{ __('kanal_pengaduan_resmi.laporbupati_desc') }}</p>
                                    <div class="mt-auto">
                                        <a href="https://www.lapor.go.id/" target="_blank" class="btn btn-outline-danger btn-sm w-100 d-flex justify-content-center align-items-center gap-2">
                                            <i class="fas fa-external-link-alt"></i> {{ __('kanal_pengaduan_resmi.visit_laporbupati') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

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

            <aside class="sidebar-kanan">
                <h2>{{ __('kanal_pengaduan_resmi.news') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
