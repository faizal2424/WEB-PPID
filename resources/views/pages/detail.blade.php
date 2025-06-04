@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
         <h1>{{ $data['judul'] ?? 'Tanpa Judul' }}</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <div class="mt-3">
                    {!! $data['deskripsi'] ?? '<em>Deskripsi belum tersedia.</em>' !!}
                </div>

                @if (!empty($data['url']))
                    <div class="mt-4">
                        <h5>Link Terkait</h5>
                        @foreach(explode(',', $data['url']) as $url)
                            <a href="{{ trim($url) }}" target="_blank" class="btn btn-sm btn-warning me-2 mb-2">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                        @endforeach
                    </div>
                @endif
        </section>
         <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
    </div>
</main>
@endsection
