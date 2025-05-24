@extends('layouts.app')
<?php
// echo '<pre>';
// print_r($beritaLain);
// echo '</pre>';
// exit();
?>
@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1 class="text-3xl font-bold mb-8 text-center">Berita PPID Kabupaten Semarang</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                @if ($berita)
                    <div class="rounded-xl shadow-md overflow-hidden bg-white hover:shadow-xl transition">
                        <h2 class="text-2xl font-semibold mb-3">{{ $berita['title'] }}</h2>
                        <div class="p-6">
                            <p class="text-sm text-gray-500 mb-2">
                                <i class="fas fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($berita['modified'])->locale('id')->translatedFormat('l, d M Y H:i') }}
                                •
                                <i class="fas fa-folder"></i>
                                {{ $berita['kategori'] }}
                                •
                                <i class="fas fa-tag"></i>
                                {{ $berita['tags'] }}
                            </p>
                            <div class="prose lg:prose-xl max-w-none">
                                {!! $berita['isi'] !!}
                            </div>

                            <p>( <b>{{ $berita['author'] }}</b> )</p>

                        </div>
                    </div>
                @endif
            </section>

            @if (count($beritaList) > 0)
                <aside class="sidebar-kanan">
                    <h2 class="text-2xl font-semibold mb-3">Berita Lainnya</h2>
                    @include('components.berita-lainnya', ['beritaLain' => $beritaList])
                </aside>
            @endif

        </div>
    </main>
@endsection
