@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Informasi Berkala</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <div class="daftar-informasi-publik-kabupaten" id="informasi-list">
                <p>Memuat data...</p>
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

    function renderInformasi(items) {
        let html = '<ul>';
        items.forEach(item => {
            html += `
                <li>
                    <strong>${item.judul}</strong><br>
                    <small>${item.deskripsi ?? ''}</small><br>
                    <span class="badge">${item.kategori}</span>
                    ${item.url ? `<div><a href="${item.url}" target="_blank" style="color:blue;">Lihat Dokumen</a></div>` : ''}
            `;

            if (item.children && item.children.length > 0) {
                html += renderInformasi(item.children); // Rekursif
            }

            html += '</li>';
        });
        html += '</ul>';
        return html;
    }

    $(document).ready(async function () {
        const token = await fetchGuestToken();

        try {
            const res = await fetch('{{ route("informasipublik.data") }}', {
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });

            const json = await res.json();

            if (json.value === 1 && json.data.length > 0) {
                const html = renderInformasi(json.data);
                $('#informasi-list').html(html);
            } else {
                $('#informasi-list').html('<p>Data tidak tersedia.</p>');
            }
        } catch (error) {
            console.error(error);
            $('#informasi-list').html('<p>Gagal memuat data.</p>');
        }
    });
</script>
@endpush
