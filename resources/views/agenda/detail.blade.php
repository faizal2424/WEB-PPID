@extends('layouts.app')

@section('content')
    <style>
        .agenda-item img {
            transition: transform 0.3s ease;
        }

        .agenda-item img:hover {
            transform: scale(1.03);
        }
    </style>
    <main class="container-ppid">
        <div class="judul mb-4">
            <h1 class="text-center">{{ $agenda['judul']}}</h1>
        </div>

        <div class="container-section d-flex justify-content-center">
            <section class="isi-section w-100" style="max-width: 1280px; margin: auto;">
                {{-- Galeri --}}
                @if(!empty($agenda['fotos']))
                    <section class="mb-5">
                        <h3 class="mb-3">Galeri Foto Kegiatan</h3>
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
                            @foreach($agenda['fotos'] as $item)
                                @php
                                    $imageUrl = route('preview.thumbnail', ['path' => $item['file_path']]);
                                    $caption = $item['caption'] ?? 'Kegiatan';
                                @endphp
                                <div class="col agenda-item">
                                    <a href="{{ $imageUrl }}" data-lightbox="agenda" data-title="{{ $caption }}">
                                        <img src="{{ $imageUrl }}" alt="{{ $caption }}" class="img-fluid shadow-sm"
                                            style="height: 180px; object-fit: cover; width: 100%;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Deskripsi --}}
                <section class="mb-5">
                    <div class="description-box">
                        <p class="mb-2">
                            <strong>Tanggal Kegiatan:</strong><br>
                            {{ \Carbon\Carbon::parse($agenda['tanggal'])->translatedFormat('d F Y') }}
                        </p>
                        <p>
                            <strong>Deskripsi:</strong><br>
                            {{ $agenda['deskripsi'] }}
                        </p>
                    </div>
                </section>

                {{-- Agenda Lainnya --}}
                @if(!empty($agendaLainnya))
                    <section class="mb-5">
                        <h3 class="mb-3">Agenda Lainnya</h3>
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                            @foreach($agendaLainnya as $item)
                                @php
                                    $slug = \Illuminate\Support\Str::slug($item['judul']);
                                @endphp
                                <div class="col">
                                    <div class="card shadow-sm h-100">
                                        <div class="card-body">
                                            <a href="{{ route('agenda.show', ['slug' => $slug]) }}"
                                                class="stretched-link text-decoration-none text-dark">
                                                {{ $item['judul'] }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </section>

        </div>
    </main>
@endsection
