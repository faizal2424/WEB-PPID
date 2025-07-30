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
                            <!--<p class="mt-4 text-sm italic">( <b>{{ $highlight['author'] }}</b> )</p>-->
                        </div>
                    </div>
                @endif
            </section>


            @if ($paginatedBeritaLain->count() > 0)
                <aside class="sidebar-kanan">
                    <h2 class="text-2xl font-semibold mb-3">{{ __('berita.more_news') }}</h2>
                    <div class="swiper swiper-berita">
                        <div class="swiper-wrapper">
                            @foreach ($paginatedBeritaLain as $berita)
                                @include('components.card-berita', ['berita' => $berita])
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-center mt-2">
                            <nav style="background-color: #faebd700; !important;">
                                {{ $paginatedBeritaLain->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
                            </nav>
                        </div>
                    </div>

                </aside>
            @endif

        </div>
    </main>
    <style>
        .pagination {
            gap: 0.25rem !important;
            /* atau 2px, bisa kamu sesuaikan */
        }

        .pagination .page-item {
            margin-right: 0px !important;
        }

        .pagination .page-link {
            padding: 0.4rem 0.7rem;
            font-size: 0.9rem;
        }

        </style>
@endsection
