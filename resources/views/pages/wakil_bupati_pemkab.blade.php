@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Wakil Bupati Semarang</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Wakil Bupati</h2>
                <img src="{{ asset('img/pemkab/wakil-bupati.jpeg') }}" style="max-width: 20%" alt="Wakil Bupati Semarang" class="wabup-img">

                <div class="riwayat-hidup">
                    <h3>Riwayat Hidup</h3>
                    <table>
                        <tr>
                            <td class="label">Nama</td>
                            <td class="value">Dra. Hj. Nur Arifah</td>
                        </tr>
                        <tr>
                            <td class="label">Tempat, Tanggal Lahir</td>
                            <td class="value">Kabupaten Semarang, 12 Maret 1975</td>
                        </tr>
                        <tr>
                            <td class="label">Agama</td>
                            <td class="value">Islam</td>
                        </tr>
                        <tr>
                            <td class="label">Suami</td>
                            <td class="value">H. Agus Djatmiko</td>
                        </tr>
                        <tr>
                            <td class="label">Alamat</td>
                            <td class="value">Desa Rembes, Kecamatan Bringin, Kabupaten Semarang</td>
                        </tr>
                    </table>
                </div>

                <div class="riwayat-pendidikan">
                    <h3>Riwayat Pendidikan</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>JENJANG</th>
                                <th>NAMA SEKOLAH</th>
                                <th>LULUS TAHUN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>SD</td>
                                <td>SD Negeri Rembes</td>
                                <td>1987</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>SMP</td>
                                <td>SMP Negeri 2 Bringin</td>
                                <td>1990</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>SMA</td>
                                <td>SMA Negeri 1 Ungaran</td>
                                <td>1993</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>S1</td>
                                <td>Universitas Negeri Semarang</td>
                                <td>1998</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>S2</td>
                                <td>Universitas Diponegoro Semarang</td>
                                <td>2005</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="riwayat-kerja">
                    <h3>Pengalaman Kerja</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA ORGANISASI</th>
                                <th>JABATAN</th>
                                <th>MULAI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Pemerintah Desa Rembes</td>
                                <td>Kepala Desa</td>
                                <td>2013–2024</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Pemerintah Kabupaten Semarang</td>
                                <td>Wakil Bupati</td>
                                <td>2025–sekarang</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="riwayat-organisasi">
                    <h3>Pengalaman Organisasi</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA ORGANISASI</th>
                                <th>JABATAN</th>
                                <th>MULAI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>PKK Kecamatan Bringin</td>
                                <td>Ketua</td>
                                <td>2010</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>DPC PDI Perjuangan Kab. Semarang</td>
                                <td>Wakil Ketua</td>
                                <td>2018</td>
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
