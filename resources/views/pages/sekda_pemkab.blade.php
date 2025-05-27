@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Sekretaris Daerah Semarang</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                {{-- <h2>Sekretaris Daerah Semarang</h2> --}}
                <img src="{{ asset('img/pemkab/sekda.png') }}" style="width: 30%;" alt="Sekda Semarang" class="sekda-img">


                <div class="riwayat-hidup">
                    <h3>Riwayat Hidup</h3>

                    <table>
                        <tr>
                            <td class="label">Nama</td>
                            <td class="titikdua">:</td>
                            <td class="value">Drs. Djarot Supriyoto, M.M</td>
                        </tr>
                        <tr>
                            <td class="label">Tempat Tanggal Lahir</td>
                            <td class="titikdua">:</td>
                            <td class="value">Semarang, 13 Agustus 1965</td>
                        </tr>
                        <tr>
                            <td class="label">Agama</td>
                            <td class="titikdua">:</td>
                            <td class="value">Islam</td>
                        </tr>
                        <tr>
                            <td class="label">Istri</td>
                            <td class="titikdua">:</td>
                            <td class="value">WAHYUNINGSIH,S.SOS</td>
                        </tr>
                        <tr>
                            <td class="label">Alamat</td>
                            <td class="titikdua">:</td>
                            <td class="value">Jl. Arjuna RT 11/ RW 06</td>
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
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>SMP</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>SMA</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>S1</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>S2</td>
                                <td>Universitas Islam Sultan Agung</td>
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
                                <td>MPPP Kec.Banyubiru</td>
                                <td>-</td>
                                <td>1995</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Kasubag Perijinan</td>
                                <td>-</td>
                                <td>1999</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Kepala Sub Bagian Tata Pemerintahan Umum pada Bagian Tata Pemerintahan</td>
                                <td>-</td>
                                <td>2001</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Kasi Pelayanan pd.KPSA</td>
                                <td></td>
                                <td>2001</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Kepala Sub Bagian Pemerintahan Umum pada Bagian Tata Pemerintahan</td>
                                <td>-</td>
                                <td>2005</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>Camat Bancak</td>
                                <td>-</td>
                                <td>2006</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>Camat Jambu Kabupaten Semarang</td>
                                <td>-</td>
                                <td>2006</td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>Camat Jambu Kabupaten Semarang</td>
                                <td>-</td>
                                <td>2008</td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>Kepala Bagian Umum Sekretariat Daerah</td>
                                <td>-</td>
                                <td>2011</td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>Kepala Bagian Umum pada Sekretariat Daerah</td>
                                <td>-</td>
                                <td>2016</td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td>Asisten Administrasi Umum, Sekretariat Daerah</td>
                                <td>-</td>
                                <td>2017</td>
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
                                <td>MPPP Kec.Banyubiru</td>
                                <td>-</td>
                                <td>1995</td>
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
