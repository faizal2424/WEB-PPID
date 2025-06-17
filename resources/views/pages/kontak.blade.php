@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>{{ __('kontak.title') }}</h1>
    </div>

    <div class="container-section">
        <!-- Peta & Marker -->
        <section class="isi-section">
            <div style="width: 100%; height: 350px; border-radius: 10px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.7132606518543!2d110.4010734!3d-7.1294762!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7088a1ad09c2c3%3A0xf5a8ef6f3335270d!2sSekretariat%20Daerah%20Kabupaten%20Semarang!5e0!3m2!1sid!2sid!4v1716719320671!5m2!1sid!2sid"
                    width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div style="margin-top: 20px; padding-left: 5px; font-size: 16px;">
                <h2 style="margin-bottom: 15px; font-size: 20px; color: #800000;">
                    {{ __('kontak.office_name') }}
                </h2>

                <div style="display: flex; align-items: flex-start; margin-bottom: 10px;">
                    <span style="flex: 1; color: #000;">
                        {{ __('kontak.address') }}
                    </span>
                </div>

                <div style="display: flex; align-items: flex-start; margin-bottom: 10px;">
                    <span style="min-width: 100px; font-weight: 600; color: #333;">
                        {{ __('kontak.phone') }}
                    </span>
                    <span style="padding: 0 8px; font-weight: 600; color: #333;">:</span>
                    <span style="flex: 1; color: #000;">
                        {{ __('kontak.phone_number') }}
                    </span>
                </div>

                <div style="display: flex; align-items: flex-start; margin-bottom: 10px;">
                    <span style="min-width: 100px; font-weight: 600; color: #333;">
                        {{ __('kontak.fax') }}
                    </span>
                    <span style="padding: 0 8px; font-weight: 600; color: #333;">:</span>
                    <span style="flex: 1; color: #000;">
                        {{ __('kontak.fax_number') }}
                    </span>
                </div>

                <div style="display: flex; align-items: flex-start; margin-bottom: 10px;">
                    <span style="min-width: 100px; font-weight: 600; color: #333;">
                        {{ __('kontak.email') }}
                    </span>
                    <span style="padding: 0 8px; font-weight: 600; color: #333;">:</span>
                    <span style="flex: 1; color: #000;">
                        <a href="mailto:{{ __('kontak.email_address') }}" style="color: #0066cc; text-decoration: none;">
                            {{ __('kontak.email_address') }}
                        </a>
                    </span>
                </div>
            </div>
        </section>

        <!-- Sidebar Berita -->
        <aside class="sidebar-kanan">
            <h2>{{ __('kontak.news_title') }}</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>
</main>
@endsection
