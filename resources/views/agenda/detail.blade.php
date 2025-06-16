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
     <h4 class="mb-4">Galeri Foto Kegiatan</h4>
    {{-- Galeri Foto --}}
    <div class="container py-4">

        <div id="agenda-container" class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
            @foreach($agenda['fotos'] as $item)
                @php
                    $imageUrl = route('preview.thumbnail', ['path' => $item['file_path']]);
                    $caption = $item['caption'] ?? 'Kegiatan';
                @endphp
                <div class="col agenda-item">
                    <a href="{{ $imageUrl }}" data-lightbox="agenda" data-title="{{ $caption }}">
                        <img src="{{ $imageUrl }}" alt="{{ $caption }}"
                             class="img-fluid rounded shadow-sm"
                             style="width: 100%; height: 180px; object-fit: cover;">
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Deskripsi Kegiatan --}}
    <div class=" my-5 px-4">
        <div class="border p-4 bg-light shadow-sm d-inline-block" style="max-width: 800px;">
            <p class="mb-2">
                <strong>Tanggal Kegiatan:</strong>
                {{ \Carbon\Carbon::parse($agenda['tanggal'])->translatedFormat('d F Y') }}
            </p>
            <p class="mb-0">
                <strong>Deskripsi:</strong> {{ $agenda['deskripsi'] }}
            </p>
        </div>
    </div>

    {{-- Agenda Lainnya --}}
    @if(!empty($agendaLainnya))
        <div class="container mt-5">
            <h4 class="mb-3">Agenda Lainnya</h4>
            <ul class="list-group shadow-sm">
                @foreach($agendaLainnya as $item)
                    @php
                        $slug = \Illuminate\Support\Str::slug($item['judul']);
                    @endphp
                    <li class="list-group-item">
                        <a href="{{ route('agenda.show', ['slug' => $slug]) }}">
                            {{ $item['judul'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

</section>

    </div>
</main>
@endsection
