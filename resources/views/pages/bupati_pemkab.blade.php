@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Bupati Semarang</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Bupati</h2>
                <img src="{{ asset('img/pemkab/bupati.jpg') }}" style="max-width: 20%" alt="Bupati Semarang" class="bupati-img">

                <div class="riwayat-hidup">
                    <h3>Riwayat Hidup</h3>
                    <table>
                        <tr>
                            <td class="label">Nama</td>
                            <td class="value">H. Ngesti Nugraha, S.H., M.H</td>
                        </tr>
                        <tr>
                            <td class="label">Tempat, Tanggal Lahir</td>
                            <td class="value">Kab. Semarang, 22 November 1970</td>
                        </tr>
                        <tr>
                            <td class="label">Agama</td>
                            <td class="value">Islam</td>
                        </tr>
                        <tr>
                            <td class="label">Istri</td>
                            <td class="value">Hj. Peni Yulianingsih</td>
                        </tr>
                        <tr>
                            <td class="label">Alamat</td>
                            <td class="value">Dusun Gedad RT 10/RW 01, Desa Wates, Kecamatan Getasan, Kabupaten Semarang</td>
                        </tr>
                    </table>
                </div>

                <div class="riwayat-pendidikan">
                    <h3>Riwayat Pendidikan</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenjang</th>
                                <th>Nama Sekolah</th>
                                <th>Lulus Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>SD</td>
                                <td>SD Negeri Getasan II</td>
                                <td>1983</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>SMP</td>
                                <td>SMP Negeri 1 Getasan</td>
                                <td>1986</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>SMA</td>
                                <td>SMA Theresiana Salatiga</td>
                                <td>1989</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>S1</td>
                                <td>Universitas Slamet Riyadi Surakarta</td>
                                <td>2009</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>S2</td>
                                <td>Universitas Diponegoro Semarang</td>
                                <td>2019</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="riwayat-kerja">
                    <h3>Pengalaman Kerja</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Organisasi</th>
                                <th>Jabatan</th>
                                <th>Mulai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>DPRD Kab. Semarang</td>
                                <td>Anggota</td>
                                <td>2004 – 2009</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>DPRD Kab. Semarang</td>
                                <td>Sekretaris Komisi C</td>
                                <td>2009 – 2014</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>DPRD Kab. Semarang</td>
                                <td>Ketua Komisi C</td>
                                <td>2014 – 2015</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Wakil Bupati Semarang</td>
                                <td>Wakil Bupati</td>
                                <td>2016 – 2021</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Bupati Semarang</td>
                                <td>Bupati</td>
                                <td>2021 – 2025</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="riwayat-organisasi">
                    <h3>Pengalaman Organisasi</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Organisasi</th>
                                <th>Jabatan</th>
                                <th>Mulai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Bankorcam Pdi Promega Kec. Getasan</td>
                                <td>-</td>
                                <td>1998</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>PAC PDI Perjuangan Kec. Getasan</td>
                                <td>Wakil Ketua</td>
                                <td>1999</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>PAC PDI Perjuangan Kec. Getasan</td>
                                <td>Ketua</td>
                                <td>2004</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>PAC PDI Perjuangan Kec. Getasan</td>
                                <td>Ketua</td>
                                <td>2009</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>DPC PDI Perjuangan Kab. Semarang</td>
                                <td>Bendahara</td>
                                <td>2014</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>DPC PDI Perjuangan Kab. Semarang</td>
                                <td>Ketua</td>
                                <td>2019</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
