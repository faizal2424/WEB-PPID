<footer role="contentinfo" aria-label="Informasi footer">
    <div class="footer-partners">
        <img src="img/Website/jateng.png" alt="Logo Partner 1">
        <img src="img/Website/kabsemarang.png" alt="Logo Partner 2">
        <img src="img/Website/kemendagri.png" alt="Logo Partner 3">
        <img src="img/Website/lpse.png" alt="Logo Partner 4">
        <img src="img/Website/satudata.png" alt="Logo Partner 5">
    </div>
    <div class="footer-content">
        <div class="footer-info" style="text-align: left;">
            <h3>PPID Pemkab Semarang</h3>
            <p>Jl. Diponegoro No. 14, Gedung D, Ungaran, Kab.Semarang </p>
            <p>Telp: (024) 123 4567 / Fax: (024) 123 4568</p>
            <p>Email: ppid@semarangkab.go.id</p>
        </div>

        <div class="footer-social">
            <p data-lang-id="footer-visitors">Kunjungan Bulan Ini: 49,746</p>
            <h4 data-lang-id="footer-social">Media Sosial</h4>
            <a href="#" aria-label="Twitter"><img src="img/icon/twitter.png" alt="Ikon Twitter"></a>
            <a href="#" aria-label="Instagram"><img src="img/icon/instagram.png" alt="Ikon Instagram"></a>
            <a href="#" aria-label="Email"><img src="img/icon/email.png" alt="Ikon Email"></a>
        </div>
    </div>
    <div class="footer-copyright">
        <p data-lang-id="footer-copyright">© 2025 Dinas Komunikasi, Informatika dan Statistik Kabupaten Semarang</p>
    </div>
    <!-- Play-to-Speech Widget -->
    <div id="speech-widget" role="region" aria-label="Pilihan Play-to-Speech">
        <button id="speech-toggle" aria-expanded="false" aria-label="Mainkan teks sebagai suara">&#x1F50A; Dengarkan
        </button>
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

<script src="assets/js/script.js"></script>
<a href="https://wa.me/6281234567890?text=Hi%20PPID" class="wa-float" target="_blank"
    aria-label="Hubungi PPID via WhatsApp">
    <img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png" alt="WhatsApp">
</a>

<script>
    $(document).ready(function () {
        $('.datatable, #myTable').DataTable({
            responsive: true,
            paging: true,
            searching: true,
            ordering: true,
            info: true
        });
    });
</script>