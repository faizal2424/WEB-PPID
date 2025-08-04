@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('dokumen_informasi_publik.judul') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="dokumen-informasi-publik">
                    <table id="dokument-informasi-publik-table"
                        class="datatable table-center-isi table-center-th table-rounded" cellspacing="0" cellpadding="8"
                        width="100%">
                        <thead style="background-color: #001F61; color: white;">
                            <tr>
                                <th>{{ __('dokumen_informasi_publik.no') }}</th>
                                <th>{{ __('dokumen_informasi_publik.tanggal') }}</th>
                                <th>{{ __('dokumen_informasi_publik.kategori') }}</th>
                                <th>{{ __('dokumen_informasi_publik.nama_opd') }}</th>
                                <th>{{ __('dokumen_informasi_publik.judul_kolom') }}</th>
                                <th>{{ __('dokumen_informasi_publik.tipe_file') }}</th>
                                <th>{{ __('dokumen_informasi_publik.ukuran') }}</th>
                                <th>{{ __('dokumen_informasi_publik.aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        async function fetchGuestToken() {
            const res = await fetch('/token');
            const json = await res.json();
            return json.token;
        }

        $(document).ready(async function () {
            const token = await fetchGuestToken();

            $('#dokument-informasi-publik-table').DataTable({
                scrollCollapse: true,
                scrollX: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('docip.data') }}',
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    dataSrc: 'data'
                },
                columns: [
                    {
                        data: null,
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'tanggal',
                        render: function (data) {
                            let date = new Date(data);
                            let tgl = String(date.getDate()).padStart(2, '0');
                            let bln = String(date.getMonth() + 1).padStart(2, '0');
                            let thn = date.getFullYear();
                            let jam = String(date.getHours()).padStart(2, '0');
                            let mnt = String(date.getMinutes()).padStart(2, '0');
                            return `${tgl}-${bln}-${thn} ${jam}:${mnt}`;
                        }
                    },
                    { data: 'kategori' },
                    { data: 'nama_opd' },
                    {
                        data: null,
                        render: function (data) {
                            return `<strong>${data.judul}</strong><br><small>${data.keterangan}</small>`;
                        }
                    },
                    { data: 'tipe_dokumen' },
                    {
                        data: 'ukuran_file',
                        render: function (data) {
                            if (!data || isNaN(data)) return '-';
                            const bytes = parseFloat(data);
                            const kb = bytes / 1024;
                            const mb = kb / 1024;
                            const gb = mb / 1024;
                            if (gb >= 1) return gb.toFixed(2) + ' GB';
                            else if (mb >= 1) return mb.toFixed(2) + ' MB';
                            else return kb.toFixed(2) + ' KB';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function (data) {
                            if (data.tipe_file === 'url' && data.link) {
                                return `<a href="${data.link.trim()}" target="_blank" style="text-decoration: none; color: blue;">
                                    <i class="fas fa-link" style="margin-right: 5px;"></i></a>`;
                            } else {
                                return `<a href="/preview-file/dokumen-informasi-publik/${data.id}" target="_blank" style="text-decoration: none; color: blue;">
                                    <i class="fas fa-file-pdf" style="margin-right: 5px;"></i></a>`;
                            }
                        }
                    }
                ]
            });
        });
    </script>
@endpush
