<header role="banner">
    <div class="logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('img/ppid_semarang.png') }}" alt="{{ __('messages.logo_alt') }}">
        </a>
    </div>

    <nav role="navigation" aria-label="{{ __('messages.main_navigation') }}">
        <button id="menu-toggle" aria-label="{{ __('messages.toggle_menu') }}">☰</button>
        <ul id="main-menu">
            <li><a href="{{ route('home') }}">{{ __('messages.home') }}</a></li>

            <li>
                <a href="#" class="has-submenu">{{ __('messages.profile') }}</a>
                <ul>
                    <li>
                        <a href="#">{{ __('messages.gov_semarang') }}</a>
                        <ul>
                            <li><a href="{{ url('/visi-misi-pemkab') }}">{{ __('messages.vision_mission') }}</a></li>
                            <li><a href="{{ url('/sejarah-pemkab') }}">{{ __('messages.history') }}</a></li>
                            <li><a href="{{ url('/lambang-daerah-pemkab') }}">{{ __('messages.regional_emblem') }}</a></li>
                            <li>
                                <a href="{{ url('/profil-pimpinan-pemkab') }}" class="has-submenu">{{ __('messages.leaders_profile') }}</a>
                                <ul>
                                    <li><a href="{{ url('/bupati-pemkab') }}">{{ __('messages.regent') }}</a></li>
                                    <li><a href="{{ url('/wakil-bupati-pemkab') }}">{{ __('messages.vice_regent') }}</a></li>
                                    <li><a href="{{ url('/sekda-pemkab') }}">{{ __('messages.regional_secretary') }}</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ url('/daftar-opd-pemkab') }}">{{ __('messages.opd_list') }}</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">{{ __('messages.ppid_semarang') }}</a>
                        <ul>
                            <li><a href="{{ url('/visi-misi-ppid') }}">{{ __('messages.vision_mission_ppid') }}</a></li>
                            <li><a href="{{ url('/tugas-wewenang-ppid') }}">{{ __('messages.tasks_authority_ppid') }}</a></li>
                            <li><a href="{{ url('/struktur-organisasi-ppid') }}">{{ __('messages.organization_structure_ppid') }}</a></li>
                        </ul>
                    </li>
                </ul>
            </li>

            <li>
                <a href="#" class="has-submenu">{{ __('messages.public_information') }}</a>
                <ul>
                    <li><a href="{{ url('/daftar-informasi-publik-ppid-kabupaten') }}">{{ __('messages.list_public_info_ppid_district') }}</a></li>
                    <li><a href="{{ url('/daftar-informasi-publik-ppid-opd') }}">{{ __('messages.list_public_info_ppid_opd') }}</a></li>
                    <li><a href="{{ url('/dokumen-informasi-publik') }}">{{ __('messages.public_info_documents') }}</a></li>
                    <li><a href="{{ url('/informasi-publik/berkala') }}">{{ __('messages.periodic_information') }}</a></li>
                    <li><a href="{{ url('/informasi-publik/serta-merta') }}">{{ __('messages.immediate_information') }}</a></li>
                    <li><a href="{{ url('/informasi-publik/setiap-saat') }}">{{ __('messages.every_time_information') }}</a></li>
                    <li><a href="{{ url('/informasi-publik/dikecualikan') }}">{{ __('messages.excluded_information') }}</a></li>
                </ul>
            </li>

            <li>
                <a href="#" class="has-submenu">{{ __('messages.service_standards') }}</a>
                <ul>
                    <li><a href="{{ url('/standar-layanan/prosedur-permohonan-informasi') }}">{{ __('messages.procedure_info_request') }}</a></li>
                    <li><a href="{{ url('/standar-layanan/prosedur-pengajuan-keberatan') }}">{{ __('messages.procedure_objection_submission') }}</a></li>
                    <li><a href="{{ url('/standar-layanan/prosedur-penyelesaian-sengketa') }}">{{ __('messages.procedure_dispute_resolution') }}</a></li>
                    <li><a href="{{ url('/standar-layanan/prosedur-penanganan-sengketa') }}">{{ __('messages.procedure_dispute_handling') }}</a></li>
                    <li><a href="{{ url('/standar-layanan/sop-ppid') }}">{{ __('messages.sop_ppid') }}</a></li>
                    <li><a href="{{ url('/standar-layanan/kanal-layanan-informasi') }}">{{ __('messages.information_service_channel') }}</a></li>
                    <li><a href="{{ url('/standar-layanan/waktu-biaya-layanan') }}">{{ __('messages.service_time_cost') }}</a></li>
                    <li><a href="{{ url('/standar-layanan/maklumat-pelayanan-informasi') }}">{{ __('messages.service_information_declaration') }}</a></li>
                </ul>
            </li>

            <li><a href="{{ url('/berita') }}">{{ __('messages.news') }}</a></li>

            <li>
                <a href="#" class="has-submenu">{{ __('messages.reports') }}</a>
                <ul>
                    <li>
                        <a href="#">{{ __('messages.gov_semarang') }}</a>
                        <ul>
                            <li><a href="{{ url('/laporan/laporan_pemkab') }}">{{ __('messages.report_pemkab') }}</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">{{ __('messages.ppid') }}</a>
                        <ul>
                            <li><a href="{{ url('/laporan/statistik-layanan-informasi-publik') }}">{{ __('messages.statistics_public_info_service') }}</a></li>
                            <li><a href="{{ url('/laporan/laporan-ppid') }}">{{ __('messages.report_ppid') }}</a></li>
                            <li><a href="{{ url('/laporan/survey-layanan-ppid') }}">{{ __('messages.survey_service_ppid') }}</a></li>
                        </ul>
                    </li>
                </ul>
            </li>

            <li><a href="{{ url('/kontak') }}">{{ __('messages.contact') }}</a></li>
        </ul>
    </nav>

    <div class="language-toggle" role="region" aria-label="{{ __('messages.select_language') }}" style="margin-right: 3%;">
        <button class="btn" onclick="toggleSearchModal()"><i class="fa fa-search" aria-hidden="true"></i></button>
        <button onclick="window.location='{{ route('setLanguage', 'id') }}'" aria-label="{{ __('messages.bahasa_indonesia') }}">ID</button>
        <button onclick="window.location='{{ route('setLanguage', 'en') }}'" aria-label="{{ __('messages.english') }}">EN</button>

        <!-- Google Translate Custom Button -->
        {{-- <div id="google_translate_element" style="display: inline-block;"></div> --}}
    </div>

</header>
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'id',
            includedLanguages: 'id,en,jv', // tambah bahasa sesuai kebutuhan
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }
        document.addEventListener('DOMContentLoaded', function () {
        const menuToggle = document.getElementById('menu-toggle');
        const mainMenu = document.getElementById('main-menu');
        menuToggle.addEventListener('click', function () {
            mainMenu.classList.toggle('active');
        });
    });
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<style>
    /* Sembunyikan label "Select Language" */
#google_translate_element .goog-te-gadget span {
    display: none;
}

/* Ubah dropdown menjadi tombol bergaya */
#google_translate_element select {
    background-color: #8b0719;
    color: #212529;
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 5px 10px;
    font-size: 14px;
    cursor: pointer;
    font-family: inherit;
    transition: background-color 0.2s ease;
}

#google_translate_element select:hover {
    background-color: #e2e6ea;
}
</style>
