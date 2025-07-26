const PPIDApp = (() => {
    const els = {
        visitorCount: document.getElementById('visitorCount'),
        backToTop: document.getElementById('backToTop'),
        waBtn: document.querySelector('.wa-float'),
        chatBox: document.getElementById("arjuna-chat-box"),
        chatBtn: document.getElementById("open-arjuna-chat"),
        messageList: document.getElementById("arjuna-messages"),
        input: document.getElementById("arjuna-input"),
        form: document.querySelector("form")
    };

    async function fetchToken() {
        try {
            const res = await fetch('/token');
            const json = await res.json();
            return json.token;
        } catch (e) {
            console.error('Gagal ambil token:', e);
            return null;
        }
    }

    async function updateVisitorCount() {
        const token = await fetchToken();
        if (!token) return;

        try {
            const res = await fetch("/visitor-count", {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            const data = await res.json();
            const count = new Intl.NumberFormat('id-ID').format(data.count || 0);
            const template = els.visitorCount.dataset.template;
            els.visitorCount.innerHTML = template.replace(':count', count);
        } catch (e) {
            console.error('Gagal ambil visitor count', e);
        }
    }

    function handleScroll() {
        const shouldShow = window.scrollY > 100;
        if (els.backToTop) {
            els.backToTop.style.display = shouldShow ? 'block' : 'none';
        }
        if (els.waBtn) {
            els.waBtn.classList.toggle('shift-up', shouldShow);
        }
    }

    function initScrollToTop() {
        const { scrollHeight, clientHeight } = document.documentElement;
        if (scrollHeight > clientHeight && els.backToTop) {
            window.addEventListener('scroll', handleScroll);
            handleScroll();
            els.backToTop.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    }

    function appendMessage(sender, text) {
        const msg = document.createElement("div");
        msg.classList.add("arjuna-message", sender === "Anda" ? "arjuna-user" : "arjuna-bot");
        msg.innerHTML = text;
        els.messageList.appendChild(msg);
        els.messageList.scrollTop = els.messageList.scrollHeight;
    }

    async function handleChatSubmit(e) {
        e.preventDefault();
        const text = els.input.value.trim();
        if (!text) return;

        appendMessage("Anda", text);
        els.input.value = "";

        try {
            const res = await fetch("https://webppid.semarangkab.cloud/api/proxy/chat", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ message: text })
            });
            const json = await res.json();
            const reply = json.reply || json.output || "⚠️ Maaf, saya belum dapat memberikan jawaban yang sesuai.";
            appendMessage("Arjuna", reply);
        } catch (err) {
            console.error("Chat error:", err);
            appendMessage("Arjuna", "⚠️ Maaf, terjadi gangguan pada server.");
        }
    }

    function autoResizeInput() {
        els.input.style.height = "auto";
        els.input.style.height = (els.input.scrollHeight) + "px";
    }

    function toggleChat() {
        const isVisible = els.chatBox.style.display === 'flex';
        els.chatBox.style.display = isVisible ? 'none' : 'flex';
    }

    function initChat() {
        if (els.chatBtn) {
            els.chatBtn.addEventListener("click", toggleChat);
        }

        if (els.form) {
            els.form.addEventListener("submit", handleChatSubmit);
        }

        if (els.input) {
            els.input.addEventListener("keydown", (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    els.form.requestSubmit();
                }
            });

            els.input.addEventListener("input", autoResizeInput);
        }
    }

    function init() {
        document.addEventListener('DOMContentLoaded', () => {
            initScrollToTop();
            initChat();
            updateVisitorCount();
        });
    }

    return { init };
})();

PPIDApp.init();
