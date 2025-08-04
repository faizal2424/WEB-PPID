@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('daftar_informasi_publik_ppid_kabupaten.judul') }}</h1>
        </div>

        <div class="container-section d-flex justify-content-center">
            <section class="isi-section w-100">
                <div class="daftar-informasi-publik-kabupaten">
                    <table id="dip-kabupaten-table" class="datatable table-center-isi table-center-th table-rounded"
                        border="0" cellspacing="0" cellpadding="8" width="100%">
                        <thead>
                            <tr>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.no') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.kategori') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.sub_kategori') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.judul_informasi') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.ringkasan') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.pejabat_pengelola') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.penanggung_jawab') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.waktu_pembuatan') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.bentuk') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.jangka_waktu_simpan') }}</th>
                                <th>{{ __('daftar_informasi_publik_ppid_kabupaten.link') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Magic Comes Here --}}
                        </tbody>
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

        $(document).ready(async function() {
            const token = await fetchGuestToken();

            $('#dip-kabupaten-table').DataTable({
                scrollCollapse: true,
                scrollX: true,
                processing: true,
                serverSide: true,

                ajax: {
                    url: '{{ route('dipinstansi.data') }}',
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    dataSrc: 'data'
                },
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'kategori' },
                    { data: 'sub_kategori' },
                    { data: 'judul_informasi' },
                    { data: 'ringkasan' },
                    { data: 'pejabat_pengelola' },
                    { data: 'penanggung_jawab' },
                    { data: 'waktu_pembuatan' },
                    {
                        data: 'bentuk',
                        render: function(data) {
                            if (!data) return '';
                            const bentukList = data.split('/').map(part => {
                                const itemSet = new Set();
                                const formatSet = new Set();
                                part.split(',').forEach(item => {
                                    const trimmed = item.trim();
                                    const match = trimmed.match(/(\w+)\s*\(([^)]+)\)/);
                                    if (match) {
                                        itemSet.add(match[1]);
                                        formatSet.add(match[2].trim());
                                    } else {
                                        itemSet.add(trimmed);
                                    }
                                });
                                const jenisGabung = Array.from(itemSet).join(' & ');
                                const formatGabung = formatSet.size > 0 ? ` ( ${Array.from(formatSet).join(', ')} )` : '';
                                return jenisGabung + formatGabung;
                            });
                            return bentukList.join(' / ');
                        }
                    },
                    { data: 'jangka_waktu_simpan' },
                    {
                        data: 'link',
                        orderable: false,
                        render: function(data) {
                            if (!data) return '';
                            const links = data.split(',');
                            return links.map(link => {
                                const trimmed = link.trim();
                                return `<div><a href="${trimmed}" target="_blank" style="text-decoration: none; color: blue;">${trimmed}</a></div>`;
                            }).join('');
                        }
                    }
                ]
            });
        });
    </script>
@endpush
