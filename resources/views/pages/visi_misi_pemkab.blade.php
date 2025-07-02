@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('visi_misi_pemkab.visimisi.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('visi_misi_pemkab.visimisi.visi') }}</h2>
                <p>{{ __('visi_misi_pemkab.visimisi.visi_text') }}</p>

                <h2>{{ __('visi_misi_pemkab.visimisi.misi') }}</h2>
                <ol>
                    @foreach(__('visi_misi_pemkab.visimisi.misi_list') as $misi)
                        <li><p>{{ $misi }}</p></li>
                    @endforeach
                </ol>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('visi_misi_pemkab.visimisi.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
