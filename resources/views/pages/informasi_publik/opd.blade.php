@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Daftar Informasi Publik OPD</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="daftar-informasi-publik-opd">



                    <table class="datatable" border="1" cellspacing="0" cellpadding="8" width="100%">
                        <thead style="background-color: #001F61; color: white;">
                            <tr>
                                <th>No</th>
                                <th>Nama PD/OKPD</th>
                                <th>Nama Dokumen</th>
                                <th>Tahun Pembuatan</th>
                                <th>Tipe File</th>
                                <th>Ukuran</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>DINAS KOMUNIKASI DAN INFORMATIKA</td>
                                <td>DAFTAR INFORMASI PUBLIK DISKOMINFO KABUPATEN SEMARANG TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>4.21 MB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>DINAS PENDIDIKAN KAB. SEMARANG</td>
                                <td>DAFTAR INFORMASI PUBLIK DINAS PENDIDIKAN TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>3.94 MB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>KECAMATAN BAWEN</td>
                                <td>DAFTAR INFORMASI PUBLIK KECAMATAN BAWEN TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>1.02 MB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>DINAS KESEHATAN</td>
                                <td>DAFTAR INFORMASI PUBLIK DINAS KESEHATAN TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>5.12 MB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>RSUD UNGARAN</td>
                                <td>DAFTAR INFORMASI PUBLIK RSUD UNGARAN TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>3.28 MB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</td>
                                <td>DAFTAR INFORMASI PUBLIK DPUPR KABUPATEN SEMARANG TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>2.89 MB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</td>
                                <td>DAFTAR INFORMASI PUBLIK DISDUKCAPIL KABUPATEN SEMARANG TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>1.76 MB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>KECAMATAN TENGARAN</td>
                                <td>DAFTAR INFORMASI PUBLIK KECAMATAN TENGARAN TAHUN 2025</td>
                                <td>2025</td>
                                <td>pdf</td>
                                <td>920 KB</td>
                                <td><a href="#"><i class="fas fa-file-pdf" style="color:red;"></i></a></td>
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
                ordering: true,
                info: true,
            });
        });
    </script>
@endsection
