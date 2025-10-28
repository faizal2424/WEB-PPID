{{-- Widget Chatbot CERDAS Professional --}}
<style>
    /* ===== Z-Index Hierarchy ===== */
    /* Pastikan urutan layer yang benar:
       - Scroll to top: 9997
       - Chat box: 9998
       - Chat button: 9999
    */

    /* ===== Floating Button ===== */
    #arjuna-chat-bubble {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        /* Paling atas */
    }

    #open-arjuna-chat {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #800000 0%, #a00000 100%);
        box-shadow: 0 4px 20px rgba(128, 0, 0, 0.4);
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    #open-arjuna-chat img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    #open-arjuna-chat:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 30px rgba(128, 0, 0, 0.6);
    }

    #open-arjuna-chat:active {
        transform: scale(0.95);
    }

    /* Pulse animation */
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(128, 0, 0, 0.7);
        }

        70% {
            box-shadow: 0 0 0 15px rgba(128, 0, 0, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(128, 0, 0, 0);
        }
    }

    #open-arjuna-chat.pulse {
        animation: pulse 2s infinite;
    }

    /* Badge notifikasi */
    .chat-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #ff4444;
        color: white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        border: 2px solid white;
    }

    /* ===== Chat Box - Positioned to LEFT of button ===== */
    .arjuna-box {
        position: fixed;
        bottom: 20px;
        right: 95px;
        /* Disesuaikan: 20px (margin) + 60px (button width) + 15px (gap) */
        width: 380px;
        max-width: calc(100vw - 120px);
        height: 550px;
        max-height: calc(100vh - 50px);
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 8px 40px rgba(0, 0, 0, 0.15);
        z-index: 9998;
        /* Di bawah button */
        display: none;
        flex-direction: column;
        overflow: hidden;
        animation: slideInFromRight 0.3s ease-out;
    }

    .arjuna-box.active {
        display: flex;
    }

    @keyframes slideInFromRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* ===== Header ===== */
    .chat-header {
        background: linear-gradient(135deg, #800000 0%, #a00000 100%);
        color: white;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .chat-header-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.3);
        object-fit: cover;
    }

    .chat-header-info {
        flex: 1;
    }

    .chat-header-title {
        font-weight: 600;
        font-size: 16px;
        margin: 0;
        line-height: 1.2;
    }

    .chat-header-status {
        font-size: 12px;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 2px;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        background: #4ade80;
        border-radius: 50%;
        animation: blink 2s infinite;
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }
    }

    .chat-close-btn {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background 0.2s;
    }

    .chat-close-btn:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    /* ===== Messages Area ===== */
    #arjuna-messages {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: #f8f9fa;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    #arjuna-messages::-webkit-scrollbar {
        width: 6px;
    }

    #arjuna-messages::-webkit-scrollbar-track {
        background: transparent;
    }

    #arjuna-messages::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 3px;
    }

    /* ===== Message Bubbles ===== */
    .arjuna-message {
        max-width: 75%;
        padding: 12px 16px;
        border-radius: 16px;
        font-size: 14px;
        line-height: 1.5;
        word-wrap: break-word;
        animation: fadeInMessage 0.3s ease-out;
    }

    @keyframes fadeInMessage {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .arjuna-bot {
        align-self: flex-start;
        background: white;
        color: #2d3748;
        border-bottom-left-radius: 4px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .arjuna-user {
        align-self: flex-end;
        background: linear-gradient(135deg, #800000 0%, #a00000 100%);
        color: white;
        border-bottom-right-radius: 4px;
    }

    /* ===== Typing Indicator ===== */
    .typing-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        background: white;
        border-radius: 16px;
        border-bottom-left-radius: 4px;
        max-width: 70px;
        align-self: flex-start;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .typing-indicator span {
        width: 8px;
        height: 8px;
        background: #800000;
        border-radius: 50%;
        animation: typing 1.4s infinite;
    }

    .typing-indicator span:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-indicator span:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes typing {

        0%,
        60%,
        100% {
            transform: translateY(0);
            opacity: 0.7;
        }

        30% {
            transform: translateY(-10px);
            opacity: 1;
        }
    }

    /* ===== Welcome Message ===== */
    .welcome-message {
        text-align: center;
        padding: 20px;
        color: #718096;
    }

    .welcome-message img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin-bottom: 12px;
        border: 3px solid #800000;
    }

    .welcome-message h4 {
        margin: 0 0 8px 0;
        color: #2d3748;
        font-size: 16px;
    }

    .welcome-message p {
        margin: 0;
        font-size: 13px;
        line-height: 1.6;
    }

    /* ===== Quick Replies ===== */
    .quick-replies {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
        padding: 0 20px;
    }

    .quick-reply-btn {
        background: white;
        border: 1px solid #e2e8f0;
        color: #800000;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .quick-reply-btn:hover {
        background: #800000;
        color: white;
        border-color: #800000;
    }

    /* ===== Input Area ===== */
    .chat-input-area {
        padding: 16px 20px;
        background: white;
        border-top: 1px solid #e2e8f0;
    }

    .arjuna-chat-input {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        background: #f7fafc;
        border-radius: 24px;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        transition: border-color 0.2s;
    }

    .arjuna-chat-input:focus-within {
        border-color: #800000;
    }

    .arjuna-chat-textarea {
        flex: 1;
        border: none;
        background: transparent;
        resize: none;
        outline: none;
        font-size: 14px;
        line-height: 1.5;
        max-height: 100px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        padding: 4px 0;
    }

    .arjuna-send-button {
        background: linear-gradient(135deg, #800000 0%, #a00000 100%);
        border: none;
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        flex-shrink: 0;
    }

    .arjuna-send-button:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(128, 0, 0, 0.3);
    }

    .arjuna-send-button:active {
        transform: scale(0.95);
    }

    .arjuna-send-button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* ===== Timestamp ===== */
    .message-time {
        font-size: 11px;
        opacity: 0.6;
        margin-top: 4px;
        text-align: right;
    }

    .arjuna-bot .message-time {
        text-align: left;
    }

    /* ===== Powered By Footer ===== */
    .chat-footer {
        padding: 8px 20px;
        text-align: center;
        font-size: 11px;
        color: #a0aec0;
        background: #f7fafc;
        border-top: 1px solid #e2e8f0;
    }

    /* ===== Responsive Mobile ===== */
    @media (max-width: 768px) {

        /* Chat button tetap di kanan bawah */
        #arjuna-chat-bubble {
            bottom: 90px;
            /* Naik agar tidak tertutup scroll-to-top */
            right: 15px;
        }

        /* Chat box mengambil hampir full screen di mobile */
        .arjuna-box {
            width: calc(100vw - 20px);
            height: calc(100vh - 180px);
            right: 10px;
            bottom: 160px;
            /* Di atas button chat */
            max-width: none;
        }
    }

    @media (max-width: 480px) {
        #arjuna-chat-bubble {
            bottom: 80px;
            right: 10px;
        }

        .arjuna-box {
            width: calc(100vw - 16px);
            height: calc(100vh - 170px);
            right: 8px;
            bottom: 150px;
        }

        #open-arjuna-chat {
            width: 56px;
            height: 56px;
        }
    }

    /* ===== Tablet & Desktop - Chat box di sebelah kiri button ===== */
    @media (min-width: 769px) {
        .arjuna-box {
            right: 95px;
            /* 20px margin + 60px button + 15px gap */
            bottom: 20px;
        }
    }

    /* ===== Adjustments for very small screens ===== */
    @media (max-width: 360px) {
        .arjuna-box {
            width: calc(100vw - 12px);
            height: calc(100vh - 160px);
            right: 6px;
            bottom: 140px;
        }

        #arjuna-chat-bubble {
            bottom: 75px;
            right: 6px;
        }

        #open-arjuna-chat {
            width: 50px;
            height: 50px;
        }
    }

    /* ===== Ensure scroll-to-top button is visible ===== */
    /* Jika Anda punya class .scroll-to-top, pastikan z-index nya lebih rendah */
    .scroll-to-top,
    #scroll-to-top,
    .back-to-top {
        z-index: 9997 !important;
        /* Di bawah chat box */
    }

    /* ===== Landscape orientation adjustments ===== */
    @media (max-height: 500px) and (orientation: landscape) {
        .arjuna-box {
            height: calc(100vh - 100px);
            bottom: 80px;
        }

        #arjuna-chat-bubble {
            bottom: 15px;
        }
    }
</style>

{{-- Floating Button --}}
<div id="arjuna-chat-bubble">
    <button id="open-arjuna-chat" class="pulse" aria-label="Buka Chat CERDAS">
        <img src="{{ asset('img/avatar.png') }}" alt="Avatar CERDAS">
        <span class="chat-badge" style="display: none;">1</span>
    </button>
</div>

{{-- Chat Box --}}
<div id="arjuna-chat-box" class="arjuna-box">
    {{-- Header --}}
    <div class="chat-header">
        <img src="{{ asset('img/avatar.png') }}" alt="Avatar" class="chat-header-avatar">
        <div class="chat-header-info">
            <h3 class="chat-header-title">CERDAS</h3>
            <div class="chat-header-status">
                <span class="status-dot"></span>
                <span>Online - Asisten PPID</span>
            </div>
        </div>
        <button onclick="toggleChat()" class="chat-close-btn" aria-label="Tutup chat">×</button>
    </div>

    {{-- Messages Area --}}
    <div id="arjuna-messages">
        <div class="welcome-message">
            <img src="{{ asset('img/avatar.png') }}" alt="Avatar CERDAS">
            <h4>Halo! Saya CERDAS 👋</h4>
            <p>Asisten virtual PPID Kabupaten Semarang. Ada yang bisa saya bantu?</p>
        </div>

        {{-- Quick Replies --}}
        <div class="quick-replies">
            <button class="quick-reply-btn" onclick="sendQuickReply('Apa itu PPID?')">Apa itu PPID?</button>
            <button class="quick-reply-btn" onclick="sendQuickReply('Cara mengajukan permohonan informasi')">Cara ajukan
                informasi</button>
            <button class="quick-reply-btn" onclick="sendQuickReply('Kontak PPID')">Kontak PPID</button>
        </div>
    </div>

    {{-- Input Area --}}
    <div class="chat-input-area">
        <form onsubmit="sendArjunaMessage(event)">
            <div class="arjuna-chat-input">
                <textarea id="arjuna-input" class="arjuna-chat-textarea" placeholder="Ketik pertanyaan Anda..." rows="1"
                    required></textarea>
                <button type="submit" class="arjuna-send-button" id="send-btn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>

    {{-- Footer --}}
    <div class="chat-footer">
        Powered by AI • PPID Kab. Semarang
    </div>
</div>
