@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('tugas_wewenang_ppid.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('tugas_wewenang_ppid.ppid_title') }}</h2>
                <ol>
                    @foreach(__('tugas_wewenang_ppid.ppid_tasks') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>

                <h2>{{ __('tugas_wewenang_ppid.ppid_pelaksana_title') }}</h2>
                <ol>
                    @foreach(__('tugas_wewenang_ppid.ppid_pelaksana_tasks') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('tugas_wewenang_ppid.news_title') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
