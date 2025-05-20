<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PPID Kabupaten Semarang</title>
<link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon_io/favicon.ico') }}">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="https://cdn.userway.org/widget.js" data-account="0DTAPuWwiZ"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<header role="banner">
    <div class="logo">
        <img src="{{ asset('img/ppid_semarang.png') }}" alt="Logo PPID Kabupaten Semarang">
    </div>
    <nav role="navigation" aria-label="Navigasi utama">
        <button id="menu-toggle" aria-label="Toggle Menu">☰</button>
        <ul id="main-menu">
            <li><a href="{{ route('home') }}">Beranda</a></li>
            <li>
                <a href="#" class="has-submenu">Profil</a>
                <ul>
                    <li>
                        <a href="#">Pemerintah Kabupaten Semarang</a>
                        <ul>
                            <li><a href="{{ url('/visi-misi-pemkab') }}">Visi & Misi</a></li>
                            <li><a href="{{ url('/sejarah-pemkab') }}">Sejarah</a></li>
                            <li><a href="{{ url('/lambang-daerah-pemkab') }}">Lambang Daerah</a></li>
                            <li>
                                <a href="{{ url('/profil-pimpinan-pemkab') }}" class="has-submenu">Profil Pimpinan</a>
                                <ul>
                                    <li><a href="{{ url('/bupati-pemkab') }}">Bupati</a></li>
                                    <li><a href="{{ url('/wakil-bupati-pemkab') }}">Wakil Bupati</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ url('/daftar-opd-pemkab') }}">Daftar OPD</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">PPID Pemkab Semarang</a>
                        <ul>
                            <li><a href="{{ url('/visi-misi-ppid') }}">Visi & Misi PPID</a></li>
                            <li><a href="{{ url('/tugas-wewenang-ppid') }}">Tugas & Wewenang PPID</a></li>
                            <li><a href="{{ url('/struktur-organisasi-ppid') }}">Struktur Organisasi PPID</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#" class="has-submenu">Informasi Publik</a>
                <ul>
                    <li>
                        <a href="#">Daftar Informasi Berkala</a>
                    </li>
                    <li>
                        <a href="#">Informasi Serta Merta</a>
                    </li>
                    <li>
                        <a href="#">Informasi Setiap Saat</a>
                    </li>
                    <li>
                        <a href="#">Informasi Dikecualikan</a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#" class="has-submenu">Standar Layanan</a>
                <ul>
                    <li>
                        <a href="prosedur-permohonan-informasi">Prosedur Permohonan Informasi Publik</a>
                    </li>
                    <li>
                        <a href="prosedur-pengajuan-keberatan">Prosedur Pengajuan Keberatan</a>
                    </li>
                    <li>
                        <a href="prosedur-penyelesaian-sengketa">Prosedur Permohonan Penyelesaian Sengketa Informasi</a>
                    </li>
                    <li>
                        <a href="prosedur-penanganan-sengketa">Prosedur Penanganan Sengketa Informasi</a>
                    </li>
                    <li>
                        <a href="sop-ppid">SOP PPID</a>
                    </li>
                    <li>
                        <a href="kanal-layanan-informasi">Kanal Layanan Informasi</a>
                    </li>
                    <li>
                        <a href="waktu-biaya-layanan">Waktu dan Biaya Layanan</a>
                    </li>
                    <li>
                        <a href="maklumat-pelayanan-informasi">Maklumat Pelayanan Informasi Publik</a>
                    </li>
                    <li>
                        <a href="libur-cuti-bersama">Libur Nasional dan Cuti Bersama</a>
                    </li>
                </ul>
            </li>
            <li><a href="#">Berita</a></li>
            <li><a href="#">Laporan</a></li>
            <li><a href="#">Kontak</a></li>
        </ul>
    </nav>
    <div class="language-toggle" role="region" aria-label="Pilih bahasa" style="margin-right: 3%;">
        <button onclick="changeLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
        <button onclick="changeLanguage('en')" aria-label="English">EN</button>
    </div>
</header>
