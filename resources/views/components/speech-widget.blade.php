{{-- <div id="speech-popup" class="popup">
    <div class="popup-content">
        <h2>{{ __('messages.activate_voice_title') }}</h2>
        <p>{{ __('messages.activate_voice_description') }}</p>
        <button onclick="activateSpeech(true)">{{ __('messages.yes') }}</button>
        <button onclick="activateSpeech(false)">{{ __('messages.no') }}</button>
    </div>
</div>

<div id="speech-widget" role="region" aria-label="{{ __('messages.speech_label') }}">
    <button id="speech-toggle" aria-expanded="false" aria-label="{{ __('messages.listen_text') }}">
        &#x1F50A; {{ __('messages.listen') }}
    </button>

    <div id="speech-controls" style="display: none;">
        <button type="button" data-action="start">{{ __('messages.start_all') }}</button>
        <button type="button" data-action="pause">{{ __('messages.pause') }}</button>
        <button type="button" data-action="stop">{{ __('messages.stop') }}</button>

        <select id="speech-voice" aria-label="{{ __('messages.select_voice') }}"></select>

        <input type="range" id="speech-rate" min="0.5" max="2" step="0.1" value="1"
            aria-label="{{ __('messages.voice_speed') }}">
        <span>{{ __('messages.speed') }}: <span id="rate-value">1</span>x</span>
    </div>
</div> --}}

<!-- Pop-up Aktivasi Suara -->
<div id="speech-popup" class="popup" style="display: none;">
    <div class="popup-content">
        <h2>{{ __('messages.activate_voice_title') }}</h2>
        <p>{{ __('messages.activate_voice_description') }}</p>
        <button onclick="activateSpeech(true)">{{ __('messages.yes') }}</button>
        <button onclick="activateSpeech(false)">{{ __('messages.no') }}</button>
    </div>
</div>

<!-- Floating Widget Suara -->
<div id="speech-widget">
    <button id="speech-toggle" aria-label="{{ __('messages.listen_text') }}">
        🔊 <span id="speech-status">{{ __('messages.listen') }}</span>
    </button>
</div>



