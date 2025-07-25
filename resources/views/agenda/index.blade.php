@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul mb-4">
        <h1 class="text-center">Agenda Kegiatan</h1>
    </div>

    <div class="container-section d-flex justify-content-center">
        <section class="isi-section w-100" style="max-width: 1280px;">
            <div class="container py-4">
                <div id="agenda-container" class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
                   @php
                    $agendaList = $agendaKegiatan ?? []; // pastikan variabel ini dari controller
                    @endphp
                    @foreach($agendaList as $item)
                @php
                    $thumbnail = count($item['fotos']) > 0
                        ? route('preview.thumbnail', ['path' => $item['fotos'][0]['file_path']])
                        : asset('img/no-photo.png');
                    $caption = $item['judul'] ?? 'Kegiatan';
                @endphp
                <div class="col laporan-item">
                    <a href="{{ route('agenda.show', $item['slug']) }}" >
                        <img src="{{ $thumbnail }}" alt="{{ $caption }}" style="height: 190px">
                    </a>
                    <div class="laporan-title"><center><b>{{ $caption }}</b></center></div>
                </div>
            @endforeach
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <nav style="background-color: white !important;">
                        <ul class="pagination" id="pagination" style="gap: 0px !important;"></ul>
                    </nav>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection
