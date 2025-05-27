@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Tugas dan Wewenang PPID</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Tugas PPID</h2>
                <ol>
                    <li>Menyusun dan melaksanakan kebijakan layanan Informasi Publik;</li>
                    <li>Menyusun laporan pelaksanaan kebijakan layanan Informasi Publik;</li>
                    <li>Mengoordinasikan dan mengonsolidasikan proses penyimpanan, pendokumentasian, penyediaan, dan
                        pelayanan Informasi Publik;</li>
                    <li>Mengoordinasikan dan mengonsolidasikan pengumpulan dokumen Informasi Publik dari PPID Pelaksana
                        dan/atau Petugas Pelayanan Informasi di Badan Publik;</li>
                    <li>Melakukan verifikasi dokumen Informasi Publik;</li>
                    <li>Menentukan Informasi Publik yang dapat diakses publik dan layak untuk dipublikasikan;</li>
                    <li>Melakukan pengujian tentang konsekuensi atas Informasi Publik yang akan dikecualikan;</li>
                    <li>Melakukan pengelolaan, pemeliharaan, dan pemutakhiran Daftar Informasi Publik;</li>
                    <li>Menyediakan Informasi Publik secara efektif dan efisien agar mudah diakses oleh publik; dan</li>
                    <li>Melakukan pembinaan, pengawasan, evaluasi, dan monitoring atas pelaksanaan kebijakan teknis
                        Informasi Publik yang dilakukan oleh PPID Pelaksana dan/atau Petugas Pelayanan Informasi.</li>
                </ol>

                <h2>Tugas PPID Pelaksana</h2>
                <ol>
                    <li>Membantu PPID melaksanakan tanggung jawab, tugas, dan kewenangannya;</li>
                    <li>Melaksanakan kebijakan teknis layanan Informasi Publik yang telah ditetapkan PPID;</li>
                    <li>Mengonsolidasikan proses penyimpanan, pendokumentasian, penyediaan, dan pelayanan Informasi Publik;
                    </li>
                    <li>Mengumpulkan dokumen Informasi Publik dari Petugas Pelayanan Informasi di Badan Publik;</li>
                    <li>Membantu PPID melakukan verifikasi dokumen Informasi Publik;</li>
                    <li>Membantu membuat, mengelola, memelihara, dan memutakhirkan Daftar Informasi Publik; dan</li>
                    <li>Menjamin ketersediaan dan akselerasi layanan Informasi Publik agar mudah diakses oleh publik.</li>
                </ol>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
