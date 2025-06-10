<!-- resources/views/layouts/footer.blade.php -->

<footer role="contentinfo" aria-label="Informasi footer">
    <div class="footer-partners">
        <a href="https://jatengprov.go.id/" target="_blank" aria-label="Jateng"><img src="{{ asset('img/Website/jateng.png') }}" alt="Logo Partner 1"></a>
        <a href="https://main.semarangkab.go.id/" target="_blank" aria-label="KabSemarang"><img src="{{ asset('img/Website/kabsemarang.png') }}" alt="Logo Partner 2"></a>
        <a href="https://webropeg.kemendagri.go.id/" target="_blank" aria-label="Kemendagri"><img src="{{ asset('img/Website/kemendagri.png') }}" alt="Logo Partner 3"></a>
        <a href="https://lpse.semarangkab.go.id/" target="_blank" aria-label="LPSE"><img src="{{ asset('img/Website/lpse.png') }}" alt="Logo Partner 4"></a>
        <a href="https://data.go.id/" target="_blank" aria-label="SatuData"><img src="{{ asset('img/Website/satudata.png') }}" alt="Logo Partner 5"></a>
    </div>
    <div class="footer-content">
        <div class="footer-info" style="text-align: left;">
            <h3>PPID Kabupaten Semarang</h3>
            <p>Jl. Diponegoro No. 14, Gedung D, Ungaran, Kab.Semarang </p>
            <p>Telp: (024) 123 4567 / Fax: (024) 123 4568</p>
            <p>Email: ppid@semarangkab.go.id</p>
        </div>

        <div class="footer-social">
            <p>Kunjungan Bulan Ini: 49,746</p>
            <h4>Media Sosial</h4>
            <a href="https://www.instagram.com/ppidkabsemarang" target="_blank" aria-label="Instagram"><img src="{{ asset('img/icon/instagram.png') }}"
                    alt="Ikon Instagram"></a>
            <a href="https://www.youtube.com/@kominfokabupatensemarang2952" target="_blank" aria-label="Youtube"><img src="{{ asset('img/icon/youtube.png') }}" alt="Ikon Youtube"></a>
            <a href="https://www.youtube.com/@SuaraSerasiFM" target="_blank" aria-label="Radio"><img src="{{ asset('img/icon/radio.png') }}" alt="Ikon Radio"></a>
            <a href="https://www.tiktok.com/@diskominfo_kabsemarang?_t=ZS-8wv02rp5l5k&_r=1" target="_blank" aria-label="TikTok"><img src="{{ asset('img/icon/tiktok.png') }}" alt="Ikon Tiktok"></a>
            <a href=" https://www.facebook.com/diskominfokabsemarang/" target="_blank" aria-label="Facebook"><img src="{{ asset('img/icon/facebook.png') }}" alt="Ikon Facebook"></a>
        </div>
    </div>
    <div class="footer-copyright">
        <p>© 2025 Dinas Komunikasi, Informatika dan Statistik Kabupaten Semarang</p>
    </div>

    <div id="speech-widget" role="region" aria-label="Pilihan Play-to-Speech">
        <button id="speech-toggle" aria-expanded="false" aria-label="Mainkan teks sebagai suara">&#x1F50A;
            Dengarkan</button>
        <div id="speech-controls" style="display: none;">
            <button onclick="startSpeech()">Mulai Semua</button>
            <button onclick="pauseSpeech()">Jeda</button>
            <button onclick="stopSpeech()">Hentikan</button>
            <select id="speech-voice" onchange="changeVoice()">
                <option value="">Pilih Suara</option>
            </select>
            <input type="range" id="speech-rate" min="0.5" max="2" step="0.1" value="1"
                onchange="changeRate()" aria-label="Kecepatan suara">
            <span>Kecepatan: <span id="rate-value">1</span>x</span>
        </div>
    </div>
</footer>

<!-- Popup for Speech Activation -->
<div id="speech-popup" class="popup">
    <div class="popup-content">
        <h2>Aktifkan Fitur Suara?</h2>
        <p>Apakah Anda ingin mengaktifkan fitur membaca teks dengan suara untuk memudahkan akses?</p>
        <button onclick="activateSpeech(true)">Ya</button>
        <button onclick="activateSpeech(false)">Tidak</button>
    </div>
</div>

<a href="https://wa.me/6281234567890?text=Hi%20PPID" class="wa-float" target="_blank"
    aria-label="Hubungi PPID via WhatsApp">
    <img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png" alt="WhatsApp">
</a>
<script>
    $(document).ready(function() {
        $('.datatable-profil').DataTable({
            responsive: true,
            paging: true,
            searching: true,
            ordering: true,
            info: true
        });
    });
</script>
