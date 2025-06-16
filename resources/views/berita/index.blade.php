@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1 class="text-3xl font-bold mb-8 text-center">
                {{ __('berita.title') }}
            </h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                @if ($highlight)
                    <div class="rounded-xl shadow-md overflow-hidden bg-white hover:shadow-xl transition">
                        <div class="p-6">
                            <h2 class="text-2xl font-semibold mb-3">
                                {{ $highlight['title'] }}
                            </h2>
                            <p class="text-sm text-gray-500 mb-2">
                                <i class="fas fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($highlight['modified'])->locale('id')->translatedFormat('l, d M Y H:i') }}
                                &nbsp;•&nbsp;
                                <i class="fas fa-folder"></i> {{ $highlight['kategori'] }}
                                &nbsp;•&nbsp;
                                <i class="fas fa-tag"></i> {{ $highlight['tags'] }}
                            </p>
                            <div class="prose lg:prose-xl max-w-none">
                                {!! $highlight['isi'] !!}
                            </div>
                            <p class="mt-4 text-sm italic">( <b>{{ $highlight['author'] }}</b> )</p>
                        </div>
                    </div>
                @endif
            </section>

            @if ($beritaLain->count() > 0)
                <aside class="sidebar-kanan">
                    <h2 class="text-2xl font-semibold mb-3">{{ __('berita.more_news') }}</h2>
                    @include('components.berita-lainnya', ['beritaLain' => $beritaLain])
                </aside>
            @endif
        </div>
    </main>
@endsection
