@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('visi_misi_ppid.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('visi_misi_ppid.visi_title') }}</h2>
                <p>{{ __('visi_misi_ppid.visi_text') }}</p>

                <h2>{{ __('visi_misi_ppid.misi_title') }}</h2>
                <ol>
                    @foreach(__('visi_misi_ppid.misi_list') as $item)
                        <li><p>{{ $item }}</p></li>
                    @endforeach
                </ol>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('visi_misi_ppid.news_title') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
