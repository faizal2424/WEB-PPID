@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Daftar Informasi Publik Kabupaten</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="daftar-informasi-publik-kabupaten">
                    <style>
                        .datatable th,
                        .datatable td {
                            text-align: center;
                            vertical-align: middle;
                        }

                        .datatable td {
                            padding: 8px;
                        }

                        .datatable-category {
                            background-color: #f2f2f2;
                            font-weight: bold;
                            text-align: left !important;
                            padding: 10px;
                        }
                    </style>

                    <table class="datatable" border="1" cellspacing="0" cellpadding="8" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Informasi</th>
                                <th>Ringkasan Isi Informasi</th>
                                <th>Pejabat Yang Menguasai Informasi</th>
                                <th>Penanggung Jawab Pembuat Informasi</th>
                                <th>Waktu Pembuatan Informasi</th>
                                <th>Bentuk Informasi Yang Tersedia</th>
                                <th>Jangka Waktu Penyimpana</th>
                                <th>Jenis Media Yang Memuat Informasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Kategori Utama -->
                            {{-- <tr class="kategori-row">
                                <td colspan="9" class="datatable-category text-left fw-bold">A. Informasi Wajib Diumumkan
                                    Secara Berkala</td>
                            </tr> --}}

                            <!-- Subkategori -->
                            {{-- <tr class="kategori-row">
                                <td colspan="9" class="datatable-category text-left fw-bold">1. Informasi Tentang Badan
                                    Publik</td>
                            </tr> --}}

                            <!-- Data Dummy -->
                            <tr>
                                <td>1</td>
                                <td>Kedudukan / Domisili</td>
                                <td>Alamat lengkap Pemerintah Kabupaten Semarang</td>
                                <td>PPID Kabupaten</td>
                                <td>PPID Kabupaten</td>
                                <td>2025, Ungaran</td>
                                <td>Hard & Soft (PDF)</td>
                                <td>Selama Berlaku</td>
                                <td><a href="https://semarangkab.go.id/kantor">Link</a></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Visi dan Misi</td>
                                <td>Visi Misi Pemerintah Kabupaten Semarang</td>
                                <td>PPID Kabupaten</td>
                                <td>PPID Kabupaten</td>
                                <td>2025, Ungaran</td>
                                <td>Hard & Soft (PDF)</td>
                                <td>Selama Berlaku</td>
                                <td><a href="https://semarangkab.go.id/visi-misi">Link</a></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Tugas dan Fungsi</td>
                                <td>Tugas dan Fungsi berdasarkan Peraturan Bupati</td>
                                <td>PPID Kabupaten</td>
                                <td>PPID Kabupaten</td>
                                <td>2025, Ungaran</td>
                                <td>Hard & Soft (PDF)</td>
                                <td>Selama Berlaku</td>
                                <td><a href="https://semarangkab.go.id/tugas">Link</a></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Struktur Organisasi</td>
                                <td>Struktur Organisasi Pemkab Semarang</td>
                                <td>PPID Kabupaten</td>
                                <td>PPID Kabupaten</td>
                                <td>2025, Ungaran</td>
                                <td>Hard & Soft (PDF)</td>
                                <td>Selama Berlaku</td>
                                <td><a href="https://semarangkab.go.id/struktur">Link</a></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Website Resmi</td>
                                <td>Alamat website dan kanal informasi resmi Kabupaten Semarang</td>
                                <td>PPID Kabupaten</td>
                                <td>PPID Kabupaten</td>
                                <td>2025, Ungaran</td>
                                <td>Soft (Link)</td>
                                <td>Selama Berlaku</td>
                                <td><a href="https://semarangkab.go.id">Link</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>


            </section>

            <!-- Sidebar Berita -->
            {{-- <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('partials.sidebar')
            </aside> --}}
        </div>
    </main>
    <script>
        $(document).ready(function() {
            $('.datatable, #myTable').DataTable({
                responsive: true,
                paging: true,
                searching: true,
                ordering: false,
                info: true,

                rowCallback: function(row, data, index) {
                    // Jika baris memiliki class kategori, sembunyikan dari DataTables
                    if ($(row).hasClass('kategori-row')) {
                        // Sembunyikan baris dari DataTables internal (jangan ikut dihitung)
                        $(row).css('display', 'none');
                    }
                },

                drawCallback: function(settings) {
                    // Tampilkan kembali baris kategori secara visual (di luar DataTables)
                    $('.kategori-row').each(function() {
                        $(this).css('display', 'table-row'); // show manually
                    });
                }
            });
        });
    </script>
@endsection
