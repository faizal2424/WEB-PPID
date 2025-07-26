document.addEventListener('DOMContentLoaded', () => {
    ChatArjuna.init();
});

const ChatArjuna = (function () {
    let voices = [];
    let selectedVoice = null;
    let utterance = null;

    return {
        init: function () {
            this.bindChatToggle();
            this.bindSpeechWidget();
            this.populateVoices();
        },

        bindChatToggle: function () {
            const chatToggle = document.getElementById('chat-toggle');
            const chatWidget = document.getElementById('chat-widget');

            if (chatToggle && chatWidget) {
                chatToggle.addEventListener('click', () => {
                    const isExpanded = chatToggle.getAttribute('aria-expanded') === 'true';
                    chatToggle.setAttribute('aria-expanded', String(!isExpanded));
                    chatWidget.style.display = isExpanded ? 'none' : 'block';
                });
            }
        },

        bindSpeechWidget: function () {
            const toggleBtn = document.getElementById('speech-toggle');
            const speechControls = document.getElementById('speech-controls');

            if (toggleBtn && speechControls) {
                toggleBtn.addEventListener('click', () => {
                    const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
                    toggleBtn.setAttribute('aria-expanded', String(!isExpanded));
                    speechControls.style.display = isExpanded ? 'none' : 'block';
                });

                document.getElementById('speech-rate').addEventListener('input', this.changeRate);
                document.getElementById('speech-voice').addEventListener('change', this.changeVoice);
            }
        },

        populateVoices: function () {
            const voiceSelect = document.getElementById('speech-voice');
            voices = window.speechSynthesis.getVoices();

            if (!voices.length) {
                window.speechSynthesis.onvoiceschanged = () => {
                    voices = window.speechSynthesis.getVoices();
                    this.populateVoices();
                };
                return;
            }

            voices.forEach((voice, index) => {
                const option = document.createElement('option');
                option.value = index;
                option.textContent = `${voice.name} (${voice.lang})`;
                voiceSelect.appendChild(option);
            });
        },

        startSpeech: function () {
            const textToRead = ChatArjuna.collectText();
            if (!textToRead) return;

            utterance = new SpeechSynthesisUtterance(textToRead);
            utterance.rate = parseFloat(document.getElementById('speech-rate').value);
            if (selectedVoice) {
                utterance.voice = voices[selectedVoice];
            }

            window.speechSynthesis.speak(utterance);
        },

        pauseSpeech: function () {
            window.speechSynthesis.pause();
        },

        stopSpeech: function () {
            window.speechSynthesis.cancel();
        },

        changeVoice: function () {
            selectedVoice = parseInt(this.value);
        },

        changeRate: function () {
            const rateValue = document.getElementById('rate-value');
            rateValue.textContent = this.value;
        },

        collectText: function () {
            const chatMessages = document.querySelectorAll('.chatbot-message');
            return Array.from(chatMessages)
                .map(msg => msg.textContent.trim())
                .join(' ');
        }
    };
})();
