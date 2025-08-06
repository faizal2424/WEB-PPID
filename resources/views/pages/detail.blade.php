@extends('layouts.app')
<style>
    a {
        text-decoration: none !important;
        /* color: rgb(175 3 3) !important; */
    }
    a:hover {
        text-decoration: underline;
    }
</style>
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
                    @if (!empty($data['url']))
                        @php
                            $urls = explode(',', $data['url']);
                            $no = 1;
                        @endphp
                        <ul class="list-unstyled mt-3">
                            @foreach ($urls as $url)
                                @php $url = trim($url); @endphp
                                @if (!empty($url))
                                    <li class="mb-1">
                                        <i class="fas fa-link text-primary me-1"></i>
                                        {{-- <a href="{{ $url }}" target="_blank" rel="noopener">{{ $url }}</a> --}}
                                        <a href="{{ $url }}" target="_blank" rel="noopener">{{ 'Link Terkait ke '.$no++ }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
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
                                       <!-- <embed src="{{ env('API_BASE_URL').'/'.$file['file_path'] }}" type="application/pdf" width="100%" height="600px" /> -->
					<iframe src="{{ env('API_BASE_URL').'/'.$file['file_path'] }}" width="100%" height="600px" style="border: none; display: block;"></iframe>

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
<style>
    .modal-backdrop {
        z-index: 1040 !important;
    }

    .modal {
        z-index: 1050 !important;
    }

    .container-ppid, .container-section {
        z-index: auto !important;
    }

	.modal-content{
	max-width: 100% !important;
	}

</style>
