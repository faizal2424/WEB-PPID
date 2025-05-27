@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul text-center">
            <h1>Statistik Layanan Informasi Publik</h1>
        </div>

        <div class="container-section mt-4">
            <section class="isi-section">
                <h2 class="text-center mb-4">( PPID Kabupaten )</h2>

                <div class="row g-4">
                    <!-- Chart 1 -->
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">Persentase Permohonan Selesai</h5>
                                <canvas id="permohonanChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Chart 2 -->
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">Informasi Publik Berdasarkan Kategori</h5>
                                <canvas id="kategoriChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Chart 3 -->
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">Alasan Permohonan Keberatan</h5>
                                <canvas id="keberatanChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart 4 -->
                <div class="card shadow-sm mt-5">
                    <div class="card-body">
                        <h5 class="card-title text-center">Statistik Permohonan Selesai 7 Bulan Terakhir</h5>
                        <canvas id="statistikBulananChart" style="max-height: 400px;"></canvas>
                    </div>
                </div>

                <!-- Script Section -->
                <script>
                    // Chart 1: Persentase Permohonan Selesai
                    new Chart(document.getElementById("permohonanChart"), {
                        type: 'doughnut',
                        data: {
                            labels: ['Selesai (4791)', 'Dalam Proses (90)'],
                            datasets: [{
                                data: [4791, 90],
                                backgroundColor: ['#28a745', '#dcdcdc'],
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });

                    // Chart 2: Informasi Publik Berdasarkan Kategori
                    new Chart(document.getElementById("kategoriChart"), {
                        type: 'pie',
                        data: {
                            labels: ['Tersedia setiap saat (419)', 'Berkala (2695)', 'Serta merta (3176)', 'Dikecualikan (1)'],
                            datasets: [{
                                data: [419, 2695, 3176, 1],
                                backgroundColor: ['#001f3f', '#0074D9', '#FF851B', '#FF4136']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });

                    // Chart 3: Alasan Permohonan Keberatan
                    new Chart(document.getElementById("keberatanChart"), {
                        type: 'pie',
                        data: {
                            labels: [
                                'Pengecualian (7)',
                                'Tidak disediakannya informasi berkala (12)',
                                'Tidak ditanggapi (31)',
                                'Tidak ditanggapi sebagaimana yang diminta (135)',
                                'Tidak dipenuhi (64)',
                                'Pengenaan biaya yang tidak wajar (0)',
                                'Melebihi jangka waktu (4)'
                            ],
                            datasets: [{
                                data: [7, 12, 31, 135, 64, 0, 4],
                                backgroundColor: [
                                    '#001f3f', '#0074D9', '#3D9970', '#FF851B', '#FFDC00', '#AAAAAA', '#DDDDDD'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });

                    // Chart 4: Statistik Permohonan Selesai 7 Bulan Terakhir
                    new Chart(document.getElementById("statistikBulananChart"), {
                        type: 'line',
                        data: {
                            labels: ['Nov', 'Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
                            datasets: [{
                                label: 'Jumlah Permohonan Selesai',
                                data: [240, 190, 220, 265, 278, 243, 225],
                                fill: false,
                                borderColor: 'blue',
                                tension: 0.1,
                                backgroundColor: 'blue',
                                pointRadius: 5
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                </script>
            </section>
        </div>
    </main>
@endsection
