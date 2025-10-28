{{-- resource/views/partials/footer.blade.php --}}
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
    const sendBtn = document.getElementById('send-btn');
    let isTyping = false;

    // Toggle chat window
    function toggleChat() {
        chatBox.classList.toggle('active');

        if (chatBox.classList.contains('active')) {
            textarea.focus();
            chatBtn.classList.remove('pulse');
            // Hide badge
            const badge = chatBtn.querySelector('.chat-badge');
            if (badge) badge.style.display = 'none';
        }
    }

    chatBtn.addEventListener("click", toggleChat);

    // Auto-resize textarea
    textarea.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 100) + 'px';
    });

    // Enter to send (Shift+Enter for new line)
    textarea.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if (!isTyping && this.value.trim()) {
                document.querySelector('form').requestSubmit();
            }
        }
    });

    // Append message with animation
    function appendMessage(sender, text, animate = true) {
        // Remove typing indicator if exists
        const typingIndicator = messageList.querySelector('.typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }

        const msg = document.createElement("div");
        msg.classList.add("arjuna-message");

        if (sender === "user") {
            msg.classList.add("arjuna-user");
            msg.innerHTML = `${text}<div class="message-time">${getCurrentTime()}</div>`;
        } else {
            msg.classList.add("arjuna-bot");

            if (animate) {
                // Typing animation effect
                msg.innerHTML = `<div class="message-time">${getCurrentTime()}</div>`;
                messageList.appendChild(msg);
                scrollToBottom();

                typeWriter(msg, text, 0);
            } else {
                msg.innerHTML = `${text}<div class="message-time">${getCurrentTime()}</div>`;
                messageList.appendChild(msg);
                scrollToBottom();
            }
            return;
        }

        messageList.appendChild(msg);
        scrollToBottom();
    }

    // Typewriter effect
    function typeWriter(element, text, index) {
        if (index < text.length) {
            const currentText = element.innerHTML.split('<div class="message-time">')[0];
            element.innerHTML = currentText + text.charAt(index) + `<div class="message-time">${getCurrentTime()}</div>`;

            scrollToBottom();

            // Random speed untuk efek lebih natural
            const speed = Math.random() * 30 + 10;
            setTimeout(() => typeWriter(element, text, index + 1), speed);
        } else {
            isTyping = false;
            sendBtn.disabled = false;
        }
    }

    // Show typing indicator
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.classList.add('typing-indicator');
        typingDiv.innerHTML = '<span></span><span></span><span></span>';
        messageList.appendChild(typingDiv);
        scrollToBottom();
    }

    // Get current time
    function getCurrentTime() {
        const now = new Date();
        return now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }

    // Scroll to bottom
    function scrollToBottom() {
        messageList.scrollTop = messageList.scrollHeight;
    }

    // Send message
    async function sendArjunaMessage(e) {
        e.preventDefault();

        if (isTyping) return;

        const text = textarea.value.trim();
        if (!text) return;

        // Disable input
        isTyping = true;
        sendBtn.disabled = true;

        // Show user message
        appendMessage("user", text, false);
        textarea.value = "";
        textarea.style.height = 'auto';

        // Show typing indicator
        showTypingIndicator();

        try {
            const res = await fetch("https://webppid.semarangkab.cloud/api/proxy/chat", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ message: text })
            });

            const json = await res.json();
            const reply = json.reply || json.output || "⚠️ Maaf, saya belum dapat memberikan jawaban yang sesuai. Silakan coba pertanyaan lain atau hubungi petugas PPID.";

            // Delay sebelum menampilkan response (simulasi typing)
            setTimeout(() => {
                appendMessage("bot", reply, true);
            }, 800);

        } catch (err) {
            console.error("Error:", err);
            setTimeout(() => {
                appendMessage("bot", "⚠️ Maaf, terjadi gangguan pada server. Silakan coba beberapa saat lagi atau hubungi petugas PPID.", true);
            }, 800);
        }
    }

    // Quick reply function
    function sendQuickReply(text) {
        textarea.value = text;
        const form = textarea.closest('form');
        form.requestSubmit();
    }

    // Show notification badge (optional - untuk notifikasi baru)
    function showNotificationBadge() {
        const badge = chatBtn.querySelector('.chat-badge');
        if (badge && !chatBox.classList.contains('active')) {
            badge.style.display = 'flex';
            chatBtn.classList.add('pulse');
        }
    }

    // Remove welcome message on first interaction
    let firstInteraction = true;
    textarea.addEventListener('focus', function () {
        if (firstInteraction) {
            const welcome = messageList.querySelector('.welcome-message');
            const quickReplies = messageList.querySelector('.quick-replies');
            if (welcome) {
                setTimeout(() => {
                    welcome.style.display = 'none';
                    if (quickReplies) quickReplies.style.display = 'none';
                }, 100);
            }
            firstInteraction = false;
        }
    });
</script>


