@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Informasi {{ $kategoriNama }}</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <div class="daftar-informasi-publik-kabupaten" id="informasi-list">
                <div class="spinner-container">
                    <div class="spinner"></div>
                    <p>Memuat data...</p>
                </div>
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
        const abjad = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        let html = '';

        items.forEach((parent, i) => {
            const huruf = abjad[i] ?? '-';
            const parentTitle = parent.judul ?? 'Tanpa Judul';
            const hasChildren = parent.children && parent.children.length > 0;

            html += `
                <div class="mb-2 border overflow-hidden shadow-sm">
                    <div class="d-flex justify-content-between align-items-top text-white p-2 fw-bold" style="background-color: #8d0000">
                        <div>${huruf}. ${parentTitle}</div>
                        <div>
                            ${renderUrls(parent.url)}
                        </div>
                    </div>
            `;

            if (hasChildren) {
                html += `<div class="bg-light p-3">`;
                parent.children.forEach((item, index) => {
                    html += `
                        <div class="d-flex border-bottom justify-content-between py-2">
                            <div><strong>${index + 1}.</strong> ${item.judul}</div>
                            <div>${renderUrls(item.url)}</div>
                        </div>
                    `;
                });
                html += `</div>`;
            }

            html += `</div>`;
        });

        return html;
    }

    function renderUrls(urlString) {
        if (!urlString) return '';
        return urlString.split(',').map(url => `
            <a href="${url.trim()}" class="btn btn-sm btn-warning me-2 mb-1" target="_blank">
                <i class="bi bi-eye"></i> Lihat
            </a>
        `).join('<br />');
    }

   $(document).ready(async function () {
        const token = await fetchGuestToken();
        const kategori = @json($kategoriNama);

        // Tampilkan animasi loading dulu
        $('#informasi-list').html(`
            <div class="d-flex justify-content-center align-items-center flex-column py-5">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted">Sedang memuat data informasi publik...</p>
            </div>
        `);

        try {
            const res = await fetch(`{{ route("informasipublik.data") }}?kategori=${encodeURIComponent(kategori)}`, {
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });

            const json = await res.json();

            if (json.value === 1 && json.data.length > 0) {
                const html = renderInformasi(json.data);
                $('#informasi-list').html(html);
            } else {
                $('#informasi-list').html(`
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            Data tidak tersedia untuk kategori <strong>${kategori}</strong>.
                        </div>
                    </div>
                `);
            }
        } catch (error) {
            console.error(error);
            $('#informasi-list').html(`
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    <div>
                        Terjadi kesalahan saat memuat data. Silakan coba beberapa saat lagi.
                    </div>
                </div>
            `);
        }
    });

</script>
@endpush
