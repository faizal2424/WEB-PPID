@extends('layouts.app')

@section('content')
 <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('kategori.judul') }} {{ __('kategori.' . $kategoriNama, [], 'en') ?? $kategoriNama }}</h1>

        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="daftar-informasi-publik-kabupaten" id="informasi-list">
                    <div class="spinner-container">
                        <div class="spinner"></div>
                        <p>{{ __('informasi_kategori.memuat') }}</p>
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

    items.forEach((item, index) => {
        const kodeHuruf = abjad[index] ?? '-';
        const title = item.judul?.trim() || 'Tanpa Judul';
        html += `
            <div class="mb-2 border overflow-hidden shadow-sm">
                <div class="d-flex justify-content-between align-items-top text-white p-2 fw-bold" style="background-color: #8d0000">
                    <div>${kodeHuruf}. ${title}</div>
                    <div>${renderUrls(item)}</div>
                </div>
                <div class="bg-light p-3">
                    ${renderChildren(item.children || [], '', 1)}
                </div>
            </div>
        `;
    });

    return html;
}

function renderChildren(children, parentPrefix = '', level = 1) {
    let html = '';

    children.forEach((child, index) => {
        const kode = level === 1 ? `${index + 1}` : `${parentPrefix}.${index + 1}`;
        const title = child.judul?.trim() || 'Tanpa Judul';

        // Panah berulang sesuai level (mulai dari level 2)
        let arrows = '';
        if (level > 1) {
            for (let i = 1; i < level; i++) {
                arrows += `<i class="fas fa-chevron-right"></i>`;
            }
        }

        html += `
            <div class="ps-${(level + 1) * 3} border-bottom py-2">
                <div class="d-flex justify-content-between">
                    <div>
                        ${arrows} <strong>${kode}.</strong> ${title}
                    </div>
                    <div>${renderUrls(child)}</div>
                </div>
        `;

        if (child.children && child.children.length > 0) {
            html += renderChildren(child.children, kode, level + 1);
        }

        html += `</div>`;
    });

    return html;
}


function renderUrls(item) {
    const buttons = [];

    if (item.file_status == 1 && item.files && item.files.length > 0) {
        const slug = slugify(item.judul?.trim() || 'detail');
        buttons.push(`
            <a href="/detail/${slug}" class="btn btn-sm btn-warning me-2 mb-1" target="_blank">
                <i class="bi bi-eye"></i> Lihat
            </a>
        `);
    } else if (item.url && item.file_status == 0) {
        const urls = item.url.split(',');
        urls.forEach(url => {
            const trimmed = url.trim();
            if (trimmed !== '') {
                buttons.push(`
                    <a href="${trimmed}" class="btn btn-sm btn-warning me-2 mb-1" target="_blank">
                        <i class="bi bi-eye"></i> Lihat
                    </a>
                `);
            }
        });
    }

    return buttons.join('<br />');
}

function slugify(text) {
    return text.toString().toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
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
