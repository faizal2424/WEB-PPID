<header role="banner">
    <div class="logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('img/ppid_semarang.png') }}" alt="Logo PPID Kabupaten Semarang">
        </a>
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
                                    <li><a href="{{ url('/sekda-pemkab') }}">Sekretaris Daerah</a></li>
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
                    <li><a href="{{ url('/informasi-publik/kabupaten') }}">Daftar Informasi Publik PPID Kabupaten</a>
                    </li>
                    <li><a href="{{ url('/informasi-publik/opd') }}">Daftar Informasi Publik PPID OPD</a></li>
                    <li><a href="{{ url('/informasi-publik/dokumen') }}">Dokumen Informasi Publik</a></li>
                    <li><a href="{{ url('/informasi-publik/berkala') }}">Informasi Berkala</a></li>
                    <li><a href="{{ url('/informasi-publik/serta-merta') }}">Informasi Serta Merta</a></li>
                    <li><a href="{{ url('/informasi-publik/setiap-saat') }}">Informasi Setiap Saat</a></li>
                    <li><a href="{{ url('/informasi-publik/dikecualikan') }}">Informasi Dikecualikan</a></li>
                </ul>
            </li>

            <li>
                <a href="#" class="has-submenu">Standar Layanan</a>
                <ul>
                    <li><a href="{{ url('/standar-layanan/prosedur-permohonan-informasi') }}">Prosedur Permohonan
                            Informasi Publik</a>
                    </li>
                    <li><a href="{{ url('/standar-layanan/prosedur-pengajuan-keberatan') }}">Prosedur Pengajuan
                            Keberatan</a></li>
                    <li><a href="{{ url('/standar-layanan/prosedur-penyelesaian-sengketa') }}">Prosedur Permohonan
                            Penyelesaian
                            Sengketa Informasi</a></li>
                    <li><a href="{{ url('/standar-layanan/prosedur-penanganan-sengketa') }}">Prosedur Penanganan
                            Sengketa Informasi</a>
                    </li>
                    <li><a href="{{ url('/standar-layanan/sop-ppid') }}">SOP PPID</a></li>
                    <li><a href="{{ url('/standar-layanan/kanal-layanan-informasi') }}">Kanal Layanan Informasi</a>
                    </li>
                    <li><a href="{{ url('/standar-layanan/waktu-biaya-layanan') }}">Waktu dan Biaya Layanan</a></li>
                    <li><a href="{{ url('/standar-layanan/maklumat-pelayanan-informasi') }}">Maklumat Pelayanan
                            Informasi Publik</a>
                    </li>
                    {{-- <li><a href="{{ url('/standar-layanan/libur-cuti-bersama') }}">Libur Nasional dan Cuti Bersama</a>
                    </li> --}}
                </ul>
            </li>

            <li><a href="{{ url('/berita') }}">Berita</a></li>
            <li>
                <a href="#" class="has-submenu">Laporan</a>
                <ul>
                    <li>
                        <a href="#">Pemerintah Kabupaten Semarang</a>
                        <ul>
                            <li><a href="{{ url('/laporan/laporan_pemkab') }}">Laporan Pemkab</a></li>
                            {{-- <li><a href="{{ url('/lhkpn') }}">LHKPN</a></li>
                            <li><a href="{{ url('/ilppd') }}">ILPPD</a></li>
                            <li><a href="{{ url('/lkpj-bupati') }}">LKPJ Bupati</a></li>
                            <li><a href="{{ url('/lkpj-wakil-bupati') }}">LKPJ Wakil Bupati</a></li> --}}
                        </ul>
                    </li>
                    <li>
                        <a href="#">PPID</a>
                        <ul>
                            <li><a href="{{ url('/laporan/statistik-layanan-informasi-publik') }}">Statistik Layanan
                                    Informasi
                                    Publik</a></li>
                            <li><a href="{{ url('/laporan/laporan-ppid') }}">Laporan PPID</a></li>
                            <li><a href="{{ url('/laporan/survey-layanan-ppid') }}">Survey Layanan PPID</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li><a href="{{ url('/kontak') }}">Kontak</a></li>
        </ul>


    </nav>

        <div class="language-toggle" role="region" aria-label="Pilih bahasa" style="margin-right: 3%;">
           <!-- Tombol untuk membuka modal -->
            <button class="btn" onclick="toggleSearchModal()"><i class="fa fa-search" aria-hidden="true"></i></button>
            <button onclick="changeLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
            <button onclick="changeLanguage('en')" aria-label="English">EN</button>
        </div>
</header>

 <!-- Modal -->
    <div id="searchModal" class="modal">
        <div class="modal-content">

            <input type="text" id="searchInput" class="search-input" placeholder="Cari Daftar atau Dokumen Informasi Publik" onkeyup="filterSearch()">

            <ul id="searchList" class="search-list">
                <li>Daftar Informasi Publik Kota Jakarta Selatan</li>
                <li>Daftar Informasi Publik Badan Pengadaan</li>
                <li>Daftar Informasi Publik PPID Provinsi DKI</li>
                <li>Daftar Informasi Publik RSUD Pasar Minggu</li>
                <li>Daftar Informasi Publik Dinas Kominfo</li>
            </ul>

            <div class="modal-footer">
                <button class="btn-ajukan" onclick="toggleSearchModal()">Tutup</button>
            </div>
        </div>
    </div>
