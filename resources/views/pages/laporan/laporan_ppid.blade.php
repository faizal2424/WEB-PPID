@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul mb-4">
        <h1 class="text-center">{{ __('laporan_ppid.judul') }}</h1>
    </div>

    <div class="container-section d-flex justify-content-center">
        <section class="isi-section w-100" style="max-width: 1280px;">
            <div class="container py-4">
                <div id="laporan-container" class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
                    <!-- Isi laporan dimuat lewat JavaScript -->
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

@push('scripts')
<script>
    async function fetchGuestToken() {
        const res = await fetch('/token');
        const json = await res.json();
        return json.token;
    }

    async function loadLaporans() {
        const token = await fetchGuestToken();
        const container = document.getElementById('laporan-container');
        const pagination = document.getElementById('pagination');

        try {
            const response = await fetch('{{ route('laporanppid.data') }}', {
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });

            const json = await response.json();
            const items = json.data || [];

            if (items.length === 0) {
                container.innerHTML = `<div class="col"><p>{{ __('laporan_ppid.tidak_ada_data') }}</p></div>`;
                return;
            }

            const itemsPerPage = 4;
            let currentPage = 1;
            const totalPages = Math.ceil(items.length / itemsPerPage);

            function renderPage(page) {
                const start = (page - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                const currentItems = items.slice(start, end);

                let html = '';
                currentItems.forEach(item => {
                    html += `
                        <div class="col laporan-item">
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#laporanModal"
                                onclick="openLaporanModal('${item.file_laporan}', '${item.title}')">
                                <img src="${item.cover_image}" alt="Cover Laporan">
                            </a>
                            <div class="laporan-title"><center><b>${item.title}</b></center></div>
                        </div>
                    `;
                });

                container.innerHTML = html;
            }

            function renderPagination() {
                let paginationHtml = '';

                for (let i = 1; i <= totalPages; i++) {
                    paginationHtml += `
                        <li class="page-item ${i === currentPage ? 'active' : ''}">
                            <a class="page-link" href="#">${i}</a>
                        </li>
                    `;
                }

                pagination.innerHTML = paginationHtml;

                pagination.querySelectorAll('a').forEach((link, index) => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        currentPage = index + 1;
                        renderPage(currentPage);
                        renderPagination();
                    });
                });
            }

            renderPage(currentPage);
            renderPagination();

        } catch (error) {
            console.error('Gagal mengambil data laporan:', error);
            container.innerHTML = `<div class="col"><p class="text-danger">{{ __('laporan_ppid.gagal_memuat') }}</p></div>`;
        }
    }

    document.addEventListener('DOMContentLoaded', loadLaporans);

    function openLaporanModal(fileUrl, title) {
        document.getElementById('laporanModalLabel').innerText = title;
        document.getElementById('modalPdf').src = fileUrl;
    }
</script>
@endpush

<!-- Modal -->
<div class="modal fade" id="laporanModal" tabindex="-1" aria-labelledby="laporanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="laporanModalLabel">{{ __('laporan_ppid.modal_judul') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('laporan_ppid.tutup') }}"></button>
      </div>
      <div class="modal-body p-0">
        <iframe id="modalPdf" src="" width="100%" height="600px" style="border: none; display: block;"></iframe>
      </div>
    </div>
  </div>
</div>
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
