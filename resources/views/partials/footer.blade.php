<footer role="contentinfo" aria-label="{{ __('messages.footer_info') }}">
    <div class="footer-partners">
        <a href="https://jatengprov.go.id/" target="_blank" aria-label="Jateng"><img
                src="{{ asset('img/Website/jateng.png') }}" alt="Logo Partner 1"></a>
        <a href="https://main.semarangkab.go.id/" target="_blank" aria-label="KabSemarang"><img
                src="{{ asset('img/Website/kabsemarang.png') }}" alt="Logo Partner 2"></a>
        <a href="https://webropeg.kemendagri.go.id/" target="_blank" aria-label="Kemendagri"><img
                src="{{ asset('img/Website/kemendagri.png') }}" alt="Logo Partner 3"></a>
        <a href="https://lpse.semarangkab.go.id/" target="_blank" aria-label="LPSE"><img
                src="{{ asset('img/Website/lpse.png') }}" alt="Logo Partner 4"></a>
        <a href="https://data.go.id/" target="_blank" aria-label="SatuData"><img
                src="{{ asset('img/Website/satudata.png') }}" alt="Logo Partner 5"></a>
    </div>

    <div class="footer-content">
        <div class="footer-info" style="text-align: left;">
            <h3>{{ __('messages.ppid_title') }}</h3>
            <p>{{ __('messages.address') }}</p>
            <p>{{ __('messages.phone_fax') }}</p>
            <p>{{ __('messages.email') }}</p>
        </div>

        <div class="footer-social">
            <p id="visitorCount">{{ __('messages.visit_this_month', ['count' => '...']) }}</p>
            <h4>{{ __('messages.social_media') }}</h4>
            <a href="https://www.instagram.com/ppidkabsemarang" target="_blank" aria-label="Instagram"><img
                    src="{{ asset('img/icon/instagram.png') }}" alt="Ikon Instagram"></a>
            <a href="https://www.youtube.com/@kominfokabupatensemarang2952" target="_blank" aria-label="Youtube"><img
                    src="{{ asset('img/icon/youtube.png') }}" alt="Ikon Youtube"></a>
            <a href="https://www.youtube.com/@SuaraSerasiFM" target="_blank" aria-label="Radio"><img
                    src="{{ asset('img/icon/radio.png') }}" alt="Ikon Radio"></a>
            <a href="https://www.tiktok.com/@diskominfo_kabsemarang?_t=ZS-8wv02rp5l5k&_r=1" target="_blank"
                aria-label="TikTok"><img src="{{ asset('img/icon/tiktok.png') }}" alt="Ikon Tiktok"></a>
            <a href="https://www.facebook.com/diskominfokabsemarang/" target="_blank" aria-label="Facebook"><img
                    src="{{ asset('img/icon/facebook.png') }}" alt="Ikon Facebook"></a>
        </div>
    </div>

    <div class="footer-copyright">
        <p>{{ __('messages.copyright') }}</p>
    </div>

    <div id="speech-widget" role="region" aria-label="{{ __('messages.speech_label') }}">
        <button id="speech-toggle" aria-expanded="false" aria-label="{{ __('messages.listen_text') }}">&#x1F50A;
            {{ __('messages.listen') }}</button>
        <div id="speech-controls" style="display: none;">
            <button onclick="startSpeech()">{{ __('messages.start_all') }}</button>
            <button onclick="pauseSpeech()">{{ __('messages.pause') }}</button>
            <button onclick="stopSpeech()">{{ __('messages.stop') }}</button>
            <select id="speech-voice" onchange="changeVoice()">
                <option value="">{{ __('messages.select_voice') }}</option>
            </select>
<<<<<<< HEAD
            <input type="range" id="speech-rate" min="0.5" max="2" step="0.1" value="1" onchange="changeRate()"
                aria-label="{{ __('messages.voice_speed') }}">
=======
            <input type="range" id="speech-rate" min="0.5" max="2" step="0.1" value="1" onchange="changeRate()" aria-label="{{ __('messages.voice_speed') }}">
>>>>>>> ee7e759d8c7631886cb6af2343c499a3831eb828
            <span>{{ __('messages.speed') }}: <span id="rate-value">1</span>x</span>
        </div>
    </div>

<<<<<<< HEAD
    <button id="backToTop" onclick="scrollToTop()" style="
=======
    <button id="backToTop"
        onclick="scrollToTop()"
        style="
>>>>>>> ee7e759d8c7631886cb6af2343c499a3831eb828
            display: none;
            position: fixed;
            width: 30px;
            height: 30px;
            bottom: 30px;
            right: 40px;
            z-index: 999;
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
        ">
        <img src="{{ asset('img/website/top.png') }}" alt="Back to Top"
            style="width: 50px; height: 50px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
    </button>
</footer>

<div id="speech-popup" class="popup">
    <div class="popup-content">
        <h2>{{ __('messages.activate_voice_title') }}</h2>
        <p>{{ __('messages.activate_voice_description') }}</p>
        <button onclick="activateSpeech(true)">{{ __('messages.yes') }}</button>
        <button onclick="activateSpeech(false)">{{ __('messages.no') }}</button>
    </div>
</div>

<a href="https://wa.me/6289673251295?text=Hi%20PPID" class="wa-float" target="_blank" aria-label="{{ __('messages.contact_whatsapp') }}">
    <img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png" alt="WhatsApp">
</a>

<script>
    $(document).ready(function () {
        $('.datatable-profil').DataTable({
            responsive: true,
            paging: true,
            searching: true,
            ordering: true,
            info: true
        });
    });

    async function fetchGuestToken() {
        try {
            const res = await fetch('/token');
            const json = await res.json();
            return json.token;
        } catch (e) {
            console.error('Gagal ambil token:', e);
            return null;
        }
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const token = await fetchGuestToken();
        if (!token) return;

        fetch("{{ route('visitor.count') }}", {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        })
            .then(res => res.json())
            .then(data => {
                const formatted = new Intl.NumberFormat('id-ID').format(data.count || 0);
                const message = `{{ __('messages.visit_this_month', ['count' => ':count']) }}`.replace(':count', formatted);
                document.getElementById('visitorCount').innerHTML = message;
            })
            .catch(err => {
                console.error('Gagal ambil visitor count', err);
            });
    });

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function checkIfScrollNeeded() {
        const backToTopBtn = document.getElementById('backToTop');
        const waBtn = document.querySelector('.wa-float');

        const scrollHeight = document.documentElement.scrollHeight;
        const clientHeight = document.documentElement.clientHeight;

        if (scrollHeight > clientHeight) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    backToTopBtn.style.display = 'block';
                    if (waBtn) waBtn.classList.add('shift-up');
                } else {
                    backToTopBtn.style.display = 'none';
                    if (waBtn) waBtn.classList.remove('shift-up');
                }
            });
        } else {
            backToTopBtn.style.display = 'none';
            if (waBtn) waBtn.classList.remove('shift-up');
        }
    }

    document.addEventListener('DOMContentLoaded', checkIfScrollNeeded);
</script>
