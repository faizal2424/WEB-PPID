@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul text-center">
            <h1>{{ __('statistik_layanan_informasi_publik.title') }}</h1>
        </div>

        <div class="container-section mt-4">
            <section class="isi-section">
                <h2 class="text-center mb-4">{{ __('statistik_layanan_informasi_publik.subtitle') }}</h2>

                <div class="row g-4">
                    {{-- <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ __('statistik_layanan_informasi_publik.chart1') }}</h5>
                                <canvas id="statusChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ __('statistik_layanan_informasi_publik.chart1') }}</h5>
                                <canvas id="permohonanChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ __('statistik_layanan_informasi_publik.chart2') }}</h5>
                                <canvas id="kategoriChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ __('statistik_layanan_informasi_publik.chart3') }}</h5>
                                <canvas id="keberatanChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mt-5">
                    <div class="card-body">
                        <h5 class="card-title text-center">{{ __('statistik_layanan_informasi_publik.chart4') }}</h5>
                        <canvas id="statistikBulananChart" style="max-height: 400px;"></canvas>
                    </div>
                </div>

                <!-- Script Section -->
                <script>
                    const statusTypes = ['Menunggu', 'Diproses', 'Disetujui', 'Ditolak'];
                    const statusColors = {
                        'Menunggu': '#36A2EB',
                        'Diproses': '#FFCE56',
                        'Disetujui': '#63ff93',
                        'Ditolak': '#FF6384'
                    };
                    const kategoriColors = {
                        'Setiap Saat': '#001f3f',
                        'Berkala': '#0074D9',
                        'Serta Merta': '#FF851B',
                        'Dikecualikan': '#FF4136'
                    };


                    const alasanColors = {
                        'Penolakan atas permintaan informasi': '#001f3f',
                        'Tidak ditanggapinya permintaan informasi': '#3D9970',
                        'Tidak dipenuhinya permintaan informasi': '#FFDC00',
                        'Penyampaian informasi melebihi waktu': '#DDDDDD',
                        'Tidak disediakannya informasi berkala': '#0074D9',
                        'Permintaan informasi tidak sesuai': '#FF851B',
                        'Pengenaan biaya tidak wajar': '#AAAAAA'
                    };

                    const baseUrlApi = "{{ env('API_BASE_URL') }}";
                    const url = `${baseUrlApi}/api/webpages-statistik/chart-data`;

                    $.ajax({
                        url: url,
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            const statusArray = response.status;

                            // Ubah array status menjadi map (nama => jumlah)
                            const statusMap = {};
                            let selesai = 0;
                            let dalamProses = 0;

                            statusArray.forEach(item => {
                                const status = item.status_verifikasi;
                                const jumlah = parseInt(item.jumlah);

                                statusMap[status] = jumlah;

                                if (status === 'Disetujui') {
                                    selesai += jumlah;
                                } else {
                                    dalamProses += jumlah;
                                }
                            });

                            // renderStatusPieChart(statusMap);
                            renderPermohonanChart(selesai, dalamProses);

                            // kategori
                            const kategoriData = response.kategori;
                            renderKategoriChart(kategoriData);

                            // alasan
                            renderAlasanKeberatanChart(response.alasan);

                            // permohonan selesai
                             renderStatistikBulananChart(response.permohonan_selesai);
                        },
                        error: function(xhr, status, error) {
                            console.error('Gagal memuat data chart:', error);
                        }
                    });

                    function renderStatusPieChart(statusData) {
                        const labels = [];
                        const chartData = [];
                        const colors = [];

                        for (const status of statusTypes) {
                            const jumlah = statusData[status] || 0;
                            labels.push(`${status} (${jumlah})`);
                            chartData.push(jumlah);
                            colors.push(statusColors[status]);
                        }

                        new Chart(document.getElementById("statusChart"), {
                            type: 'doughnut',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: chartData,
                                    backgroundColor: colors,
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
                    }

                    function renderPermohonanChart(selesai, dalamProses) {
                        new Chart(document.getElementById("permohonanChart"), {
                            type: 'doughnut',
                            data: {
                                labels: [`Selesai (${selesai})`, `Dalam Proses (${dalamProses})`],
                                datasets: [{
                                    data: [selesai, dalamProses],
                                    backgroundColor: ['#28a745', '#ffcfab'],
                                    hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom'
                                    },
                                     tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const label = context.label || '';
                                                const value = context.parsed;
                                                return ` ${value} permohonan`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }

                    // Chart 2: Informasi Publik Berdasarkan Kategori
                    function renderKategoriChart(data) {
                        const labels = [];
                        const chartData = [];
                        const colors = [];

                        data.forEach(item => {
                            const label = `${item.type} (${item.jumlah})`;
                            labels.push(label);
                            chartData.push(parseInt(item.jumlah));
                            colors.push(kategoriColors[item.type] || '#cccccc');
                        });

                        new Chart(document.getElementById("kategoriChart"), {
                            type: 'pie',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: chartData,
                                    backgroundColor: colors
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom'
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const label = context.label || '';
                                                const value = context.parsed;
                                                return ` ${value} informasi`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }

                    // Chart 3: Alasan Permohonan Keberatan
                    function renderAlasanKeberatanChart(data) {
                        const labels = [];
                        const chartData = [];
                        const colors = [];

                        data.forEach(item => {
                            const label = `${item.alasan} (${item.jumlah})`;
                            labels.push(label);
                            chartData.push(parseInt(item.jumlah));
                            colors.push(alasanColors[item.alasan] || '#cccccc');
                        });

                        new Chart(document.getElementById("keberatanChart"), {
                            type: 'pie',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: chartData,
                                    backgroundColor: colors
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom'
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const label = context.label || '';
                                                const value = context.parsed;
                                                return ` ${value} alasan`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }

                    // Chart 4: Statistik Permohonan Selesai 7 Bulan Terakhir
                    function renderStatistikBulananChart(data) {
                        const labels = data.map(item => item.bulan);
                        const values = data.map(item => item.jumlah);

                        new Chart(document.getElementById("statistikBulananChart"), {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Jumlah Permohonan Selesai',
                                    data: values,
                                    fill: false,
                                    borderColor: 'blue',
                                    backgroundColor: 'blue',
                                    tension: 0.1,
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
                    }
                </script>
            </section>
        </div>
    </main>
@endsection
