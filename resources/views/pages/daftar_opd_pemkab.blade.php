@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Daftar Organisasi Perangkat Daerah (OPD)</h1>
        </div>

       <div class="container-section d-flex justify-content-center">
            <section class="isi-section w-100" >
                <table id="opd-table" class="display table-center-th table-rounded" width="100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jenis OPD / Unit Kerja</th>
                            <th>Nama OPD / Unit Kerja</th>
                            <th>Alamat</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Akan diisi oleh JavaScript --}}
                    </tbody>
                </table>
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

            $('#opd-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                ajax: {
                    url: '{{ route('opd.data') }}',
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
                    {
                        data: 'jenis_opd'
                    },
                    {
                        data: 'nama_opd'
                    },
                    {
                        data: 'alamat'
                    },
                    {
                        data: 'kontak',
                        render: function(data) {
                            return `
                            📞 ${data.telepon ?? '-'}<br>
                            📱 ${data.whatsapp ?? '-'}<br>
                            📧 <a href="mailto:${data.email}">${data.email}</a><br>
                            🌐 <a href="${data.website}" target="_blank">${data.website}</a>
                        `;
                        },
                        orderable: false
                    }
                ]
            });
        });
    </script>
@endpush
