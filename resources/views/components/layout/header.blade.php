<header role="banner" class="sticky-top" style="top: 0; z-index: 1020;">
    <div class="logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('img/ppid_semarang.png') }}" alt="{{ __('messages.logo_alt') }}">
        </a>
    </div>

    <nav role="navigation" aria-label="{{ __('messages.main_navigation') }}">
        <button id="menu-toggle" aria-label="{{ __('messages.toggle_menu') }}">☰</button>
        @include('partials.nav-menu')
    </nav>

    <div class="language-toggle flex items-center gap-2 mr-4" role="region"
        aria-label="{{ __('messages.select_language') }}">
        <button class="btn" onclick="toggleSearchModal()">
            <i class="fa fa-search" aria-hidden="true"></i>
        </button>

        @php
            $currentLang = app()->getLocale();
            $nextLang = $currentLang === 'id' ? 'en' : 'id';
            $label = $currentLang === 'id' ? 'EN' : 'ID';
        @endphp

        <button onclick="window.location='{{ route('setLanguage', $nextLang) }}'" class="btn"
            aria-label="Ganti Bahasa ke {{ $label }}">
            {{ $label }}
        </button>
    </div>
</header>
