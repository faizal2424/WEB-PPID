<footer role="contentinfo" aria-label="{{ __('messages.footer_info') }}">
    <div class="footer-partners">
        @php
$partners = [
    ['url' => 'https://jatengprov.go.id/', 'img' => 'jateng.png', 'label' => 'Jateng'],
    ['url' => 'https://main.semarangkab.go.id/', 'img' => 'kabsemarang.png', 'label' => 'KabSemarang'],
    ['url' => 'https://webropeg.kemendagri.go.id/', 'img' => 'kemendagri.png', 'label' => 'Kemendagri'],
    ['url' => 'https://lpse.semarangkab.go.id/', 'img' => 'lpse.png', 'label' => 'LPSE'],
    ['url' => 'https://data.go.id/', 'img' => 'satudata.png', 'label' => 'SatuData'],
];
        @endphp
        @foreach ($partners as $partner)
            <a href="{{ $partner['url'] }}" target="_blank" aria-label="{{ $partner['label'] }}">
                <img src="{{ asset('img/Website/' . $partner['img']) }}" alt="Logo {{ $partner['label'] }}">
            </a>
        @endforeach
    </div>

    <div class="footer-content">
        <div class="footer-info">
            <h3>{{ __('messages.ppid_title') }}</h3>
            <p>{{ __('messages.address') }}</p>
            <p>{{ __('messages.phone_fax') }}</p>
            <p>{{ __('messages.email') }}</p>
        </div>

        <div class="footer-social">
            <p id="visitorCount" data-template="{{ __('messages.visit_this_month', ['count' => ':count']) }}">
                {{ __('messages.visit_this_month', ['count' => '...']) }}
            </p>
            {{-- <p id="visitorCount">{{ __('messages.visit_this_month', ['count' => '...']) }}</p> --}}
            <h4>{{ __('messages.social_media') }}</h4>
            @php
$socials = [
    ['url' => 'https://www.instagram.com/ppidkabsemarang', 'icon' => 'instagram', 'label' => 'Instagram'],
    ['url' => 'https://www.youtube.com/@kominfokabupatensemarang2952', 'icon' => 'youtube', 'label' => 'Youtube'],
    ['url' => 'https://www.youtube.com/@SuaraSerasiFM', 'icon' => 'radio', 'label' => 'Radio'],
    ['url' => 'https://www.tiktok.com/@diskominfo_kabsemarang', 'icon' => 'tiktok', 'label' => 'TikTok'],
    ['url' => 'https://www.facebook.com/diskominfokabsemarang/', 'icon' => 'facebook', 'label' => 'Facebook'],
];
            @endphp
            @foreach ($socials as $social)
                <a href="{{ $social['url'] }}" target="_blank" aria-label="{{ $social['label'] }}">
                    <img src="{{ asset("img/icon/{$social['icon']}.png") }}" alt="Ikon {{ $social['label'] }}"></a>
            @endforeach
        </div>
    </div>

    <div class="footer-copyright">
        <p>{{ __('messages.copyright') }}</p>
    </div>



</footer>

<x-speech-widget />
<x-scroll-to-top />
<x-cerdas-chat />

<script>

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
            const res = await fetch("https://webppid.semarangkab.cloud/api/proxy/chat", {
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
      document.getElementById("arjuna-input").addEventListener("input", function () {
            this.style.height = "auto";
            this.style.height = (this.scrollHeight) + "px";
        });
</script>


