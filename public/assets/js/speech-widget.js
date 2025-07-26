document.addEventListener('DOMContentLoaded', () => {
    const speechToggle = document.getElementById('speech-toggle');
    const speechControls = document.getElementById('speech-controls');
    const speechVoice = document.getElementById('speech-voice');
    const speechRate = document.getElementById('speech-rate');
    const rateValue = document.getElementById('rate-value');

    let synth = window.speechSynthesis;
    let utterance = null;

    function populateVoices() {
        const voices = synth.getVoices();
        speechVoice.innerHTML = '<option value="">{{ __("messages.select_voice") }}</option>';
        voices.forEach((voice, i) => {
            const option = document.createElement('option');
            option.value = voice.name;
            option.textContent = `${voice.name} (${voice.lang})`;
            speechVoice.appendChild(option);
        });
    }

    function speakText(text) {
        if (synth.speaking) synth.cancel();
        utterance = new SpeechSynthesisUtterance(text);
        const selectedVoice = speechVoice.value;
        const voices = synth.getVoices();
        utterance.voice = voices.find(v => v.name === selectedVoice) || voices[0];
        utterance.rate = parseFloat(speechRate.value);
        synth.speak(utterance);
    }

    speechToggle.addEventListener('click', () => {
        const expanded = speechControls.style.display === 'block';
        speechControls.style.display = expanded ? 'none' : 'block';
        speechToggle.setAttribute('aria-expanded', !expanded);
    });

    document.querySelectorAll('#speech-controls [data-action]').forEach(btn => {
        btn.addEventListener('click', () => {
            const action = btn.dataset.action;
            const text = document.querySelector('#chatbot')?.innerText || 'Hello, this is the default text.';

            if (action === 'start') speakText(text);
            if (action === 'pause') synth.pause();
            if (action === 'stop') synth.cancel();
        });
    });

    speechRate.addEventListener('input', () => {
        rateValue.textContent = speechRate.value;
    });

    if (typeof speechSynthesis !== 'undefined') {
        speechSynthesis.onvoiceschanged = populateVoices;
        populateVoices();
    }
});
