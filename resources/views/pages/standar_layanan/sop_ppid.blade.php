@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('sop_ppid.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="grid-files">
                    @if(!empty($sopPpidList))
                        @foreach($sopPpidList as $sop)
                            <a href="{{ $sop['link_file'] }}" class="file-box" target="_blank">
                                <div class="file-info">
                                    <div class="file-number">{{ $sop['urutan'] }}</div>
                                    <div class="file-name">{{ $sop['judul'] }}</div>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <p>Belum ada data Regulasi PPID.</p>
                    @endif
                </div>
            </section>
            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('sop_ppid.berita') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
