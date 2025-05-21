@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Daftar Organisasi Perangkat Daerah (OPD)</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                {{-- <h2>Daftar OPD</h2> --}}
                <table id="opd-table" class="display" width="100%">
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
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#opd-table').DataTable({
                ajax: {
                    url: 'http://128.199.68.132:8097/api/opd',
                    dataSrc: 'data'
                },
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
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
                        render: function(data, type, row) {
                            return `
                                <div>
                                    📞 ${data.telepon || '-'}<br>
                                    📱 ${data.whatsapp || '-'}<br>
                                    📧 <a href="mailto:${data.email}">${data.email}</a><br>
                                    🌐 <a href="${data.website}" target="_blank">${data.website}</a>
                                </div>
                            `;
                        }
                    }
                ]
            });
        });
    </script>
@endpush
