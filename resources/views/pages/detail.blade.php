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

            {{-- details disini --}}
            @if (!empty($data['details']) && is_array($data['details']))
                <div class="mt-4">
                    <h5>Detail Informasi</h5>
                    <table class="table table-bordered">
                        <tbody>
                            @foreach($data['details'] as $key => $value)
                                <tr>
                                    <th>{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                                    <td>
                                        @if ($key === 'jenis_media' && empty($value))
                                            <a href="{{ request()->url() }}" target="_blank">{{ request()->url() }}</a>
                                        @else
                                            {{ $value ?: '-' }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif


            @if (!empty($data['files']))
                <div class="mt-4">
                    <h5>File / URL</h5>
                    @foreach($data['files'] as $index => $file)
                        <p>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#fileModal{{ $index }}">
                                <i class="fas fa-file-pdf text-danger"></i> {{ $file['nama_file'] }}
                            </a>
                        </p>

                        <!-- Modal Bootstrap 5 -->
                        <div class="modal fade" id="fileModal{{ $index }}" tabindex="-1" aria-labelledby="fileModalLabel{{ $index }}" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="fileModalLabel{{ $index }}">{{ $file['nama_file'] }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <embed src="{{ $file['file_path'] }}" type="application/pdf" width="100%" height="600px" />
                                    </div>
                                </div>
                            </div>
                        </div>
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
