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

<div id="arjuna-chat-box" class="arjuna-box"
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
        Cerdas - Asisten PPID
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
