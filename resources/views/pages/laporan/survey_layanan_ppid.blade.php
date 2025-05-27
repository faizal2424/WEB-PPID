@extends('layouts.app')

@push('styles')
    <style>
        .card-laporan {
            border-radius: 12px;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease-in-out;
        }

        .card-laporan:hover {
            transform: translateY(-5px);
        }

        .card-laporan img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }

        .card-laporan .card-body {
            padding: 1rem;
        }

        .card-laporan .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }

        .card-laporan .card-text {
            font-size: 0.875rem;
            color: #666;
            margin-bottom: 0.5rem;
        }
    </style>
@endpush

@section('content')
    <main class="container-ppid py-4">
        <div class="judul mb-4">
            <h1 class="text-center">Survey Layanan PPID</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="row text-center mx-auto mb-4">
                    @php
                        $laporans = [
                            [
                                'tahun' => 2024,
                                'judul' => 'Laporan Layanan Informasi Publik',
                                'gambar' => 'laporanPPID2024.png',
                            ],
                            [
                                'tahun' => 2023,
                                'judul' => 'Laporan Layanan Informasi Publik',
                                'gambar' => 'laporanPPID2024.png',
                            ],
                            [
                                'tahun' => 2022,
                                'judul' => 'Laporan Layanan Informasi Publik',
                                'gambar' => 'laporanPPID2024.png',
                            ],
                            ['tahun' => 2021, 'judul' => 'Laporan Tahunan PPID', 'gambar' => 'laporanPPID2024.png'],
                            ['tahun' => 2020, 'judul' => 'Laporan Tahunan PPID', 'gambar' => 'laporanPPID2024.png'],
                            ['tahun' => 2019, 'judul' => 'Laporan Tahunan PPID', 'gambar' => 'laporanPPID2024.png'],
                            [
                                'tahun' => 2018,
                                'judul' => 'Laporan Pelayanan Informasi dan Dokumentasi Publik',
                                'gambar' => 'laporanPPID2024.png',
                            ],
                            ['tahun' => 2017, 'judul' => 'Laporan Tahunan PPID', 'gambar' => 'laporanPPID2024.png'],
                        ];
                    @endphp

                    @foreach ($laporans as $laporan)
                        <div class="col">
                            <div class="card card-laporan h-100 text-center">
                                <div class="card-body">
                                    <img src="{{ asset('img/laporan/' . $laporan['gambar']) }}"
                                        alt="Laporan {{ $laporan['tahun'] }}">
                                    <div class="card-text">Laporan PPID {{ $laporan['tahun'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
@endsection
