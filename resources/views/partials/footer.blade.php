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
            <input type="range" id="speech-rate" min="0.5" max="2" step="0.1" value="1" onchange="changeRate()"
                aria-label="{{ __('messages.voice_speed') }}">
            <span>{{ __('messages.speed') }}: <span id="rate-value">1</span>x</span>
        </div>
    </div>

    <button id="backToTop" onclick="scrollToTop()" style="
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

<!-- WhatsApp Float Button -->
{{-- <a href="https://wa.me/6289673251295?text=Hi%20PPID" class="wa-float" target="_blank" aria-label="Hubungi via WhatsApp" style="width: 50px; height:50px;">
    <img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png" alt="WhatsApp" />
</a> --}}

<!-- Floating Chatbot Arjuna -->
<div id="arjuna-chat-bubble" class="wa-float">
    <button id="open-arjuna-chat" aria-label="Buka Chat Arjuna" style="
        width: 53px; height: 53px;
        background-color: #25D366;
        border-radius: 50%;
        border: none;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        color: white; font-size: 28px;
        cursor: pointer;
    ">
        💬
    </button>
</div>

<div id="arjuna-chat-box" style="
    display: none; /* hanya ini */
    position: fixed;
    bottom: 20px;
    right: 85px;
    width: 320px;
    height: 450px;
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    z-index: 999;
    overflow: hidden;
    flex-direction: column;
">
    <div style="background: #800000; color: white; padding: 10px; font-weight: bold;">
        <i class="fas fa-comments" style="margin-right: 8px;"></i>
        Arjuna - Asisten PPID
        <button onclick="toggleChat()"
            style="float:right; background:none; border:none; color:white; font-size:16px;">×</button>
    </div>
    <div id="arjuna-messages" style="flex: 1; padding: 10px; overflow-y: auto; font-size: 14px;"></div>
    <div style="padding: 10px; border-top: 1px solid #eee;">
        <form onsubmit="sendArjunaMessage(event)">
            <div class="arjuna-chat-input">
                <textarea id="arjuna-input" class="arjuna-chat-textarea" placeholder="Tulis pertanyaan Anda" rows="1"
                    required></textarea>
                <button type="submit" class="arjuna-send-button">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>
</div>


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

<script>
    const chatBox = document.getElementById("arjuna-chat-box");
    const chatBtn = document.getElementById("open-arjuna-chat");
    const messageList = document.getElementById("arjuna-messages");
    const textarea = document.getElementById('arjuna-input');

    textarea.addEventListener('keydown', function (e) {
        // Jika Enter ditekan tanpa Shift
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault(); // Mencegah baris baru
            document.querySelector('form').requestSubmit(); // Trigger submit form
        }
    });

    function toggleChat() {
        if (chatBox.style.display === 'none' || chatBox.style.display === '') {
            chatBox.style.display = 'flex';
            // appendMessage("Arjuna", "..."); ← bisa taruh greeting di sini kalau mau
        } else {
            chatBox.style.display = 'none';
        }
    }
    chatBtn.addEventListener("click", toggleChat);

    function appendMessage(sender, text) {
        const msg = document.createElement("div");
        msg.classList.add("arjuna-message");

        if (sender === "Anda") {
            msg.classList.add("arjuna-user");
        } else {
            msg.classList.add("arjuna-bot");
        }

        // msg.innerHTML = `<strong>${sender}:</strong><br>${text}`;
        msg.innerHTML = `${text}`;
        messageList.appendChild(msg);
        messageList.scrollTop = messageList.scrollHeight;
    }

    async function sendArjunaMessage(e) {
        e.preventDefault();
        const input = document.getElementById("arjuna-input");
        const text = input.value.trim();
        if (!text) return;

        appendMessage("Anda", text);
        input.value = "";

        try {
            const res = await fetch("https://backppid.semarangkab.cloud/api/proxy/chat", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ message: text })
            });

            const json = await res.json();
            const reply = json.reply || json.output || "⚠️ Maaf, saya belum dapat memberikan jawaban yang sesuai. Maklum masih pengembangan !.";
            appendMessage("Arjuna", reply);
        } catch (err) {
            console.error("Error:", err);
            appendMessage("Arjuna", "⚠️ Maaf, terjadi gangguan pada server. Silakan coba beberapa saat lagi.");
        }
    }
</script>
<script>
    document.getElementById("arjuna-input").addEventListener("input", function () {
        this.style.height = "auto";
        this.style.height = (this.scrollHeight) + "px";
    });
</script>

<style>
    #arjuna-messages {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        font-size: 14px;
        padding: 10px;
        padding-bottom: 20px;
    }

    .arjuna-message {
        margin-bottom: 10px;
        padding: 6px 10px;
        border-radius: 12px;
        max-width: 80%;
        font-size: 14px;
        line-height: 1.4;
        word-wrap: break-word;
    }

    .arjuna-user {
        background-color: #d1f0d0;
        align-self: flex-end;
        text-align: right;
        padding: 8px 12px;
        border-radius: 10px;
        max-width: 75%;
        word-wrap: break-word;
        white-space: pre-wrap;
    }

    .arjuna-bot {
        background-color: #f1f0f0;
        align-self: flex-start;
        text-align: left;
        padding: 8px 12px;
        border-radius: 10px;
        max-width: 75%;
        word-wrap: break-word;
        white-space: pre-wrap;
    }

    .arjuna-chat-input {
        display: flex;
        align-items: center;
        border: 2px solid #800000;
        border-radius: 12px;
        padding: 8px;
        background-color: #fff;
        position: relative;
    }

    .arjuna-chat-textarea {
        flex: 1;
        border: none;
        resize: none;
        outline: none;
        font-size: 14px;
        padding: 6px 8px;
        border-radius: 8px;
        min-height: 40px;
        max-height: 100px;
    }

    .arjuna-send-button {
        border: none;
        background: #f0f0f0;
        padding: 8px;
        border-radius: 8px;
        margin-left: 8px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .arjuna-send-button:hover {
        background: #e0e0e0;
    }
</style>
