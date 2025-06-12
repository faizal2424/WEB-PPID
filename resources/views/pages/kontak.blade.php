@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('kontak.title') }}</h1>
        </div>

        <div class="container-section">
            <!-- Peta & Marker -->
            <section class="isi-section">
                <div
                    style="width: 100%; height: 350px; border-radius: 10px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.7132606518543!2d110.4010734!3d-7.1294762!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7088a1ad09c2c3%3A0xf5a8ef6f3335270d!2sSekretariat%20Daerah%20Kabupaten%20Semarang!5e0!3m2!1sid!2sid!4v1716719320671!5m2!1sid!2sid"
                        width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="kontak-info" style="margin-top: 20px;">
                    <h2>{{ __('kontak.office_name') }}</h2>
                    <p>{{ __('kontak.address') }}</p>
                    <p><strong>{{ __('kontak.phone') }}</strong> {{ __('kontak.phone_number') }}</p>
                    <p><strong>{{ __('kontak.fax') }}</strong> {{ __('kontak.fax_number') }}</p>
                    <p><strong>{{ __('kontak.email') }}</strong> <a href="mailto:{{ __('kontak.email_address') }}">{{ __('kontak.email_address') }}</a></p>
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
