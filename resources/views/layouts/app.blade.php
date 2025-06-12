<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPID Kabupaten Semarang</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon_io/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <!-- Tambahkan Font Awesome CDN di bagian <head> HTML kamu -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/fontawesome.min.css" />
    <!-- Bisa di layouts/app.blade.php -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/script.js') }}?v={{ time() }}"></script>

    <script src="https://cdn.userway.org/widget.js" data-account="0DTAPuWwiZ"></script>
<style>
    .search-result-link {
    display: block;
    padding: 8px 12px;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #ddd;
    transition: background-color 0.2s;
}

.search-result-link:hover {
    background-color: #f0f0f0;
    color: #000;
}

.search-meta {
    font-size: 0.9em;
    color: #666;
}

    </style>

</head>
@include('partials.header')

<body style="display: flex; flex-direction: column; min-height: 100vh;">
    <main style="flex: 1; background-color: #e7e7e7">
        @yield('content')
    </main>
    @include('partials.footer')
    @stack('scripts')
     <!-- Modal -->
    <div id="searchModal" class="modal">
        <div class="modal-content">

            <input type="text" id="searchInput" class="search-input" placeholder="Cari Daftar atau Dokumen Informasi Publik" onkeyup="filterSearch()">

            <ul id="searchList" class="search-list"></ul>

            <div class="modal-footer">
                <button class="btn-ajukan" onclick="toggleSearchModal()">Tutup</button>
            </div>
        </div>
    </div>
    <!-- Sebelum </body> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const API_BASE_URL = "{{ env('API_BASE_URL') }}";

    function ucwords(str) {
        return str.toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
    }
    function filterSearch() {
        const query = document.getElementById('searchInput').value.trim();
        const listContainer = document.getElementById('searchList');
        listContainer.innerHTML = '';

        if (query.length < 2) return;

        fetch(`${API_BASE_URL}/api/search-webpages?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                if (data.length === 0) {
                    listContainer.innerHTML = '<li>Tidak ditemukan.</li>';
                    return;
                }

                data.forEach(item => {
                    const li = document.createElement('li');
                    const typeLabel = item.type === 'Dokumen Informasi Publik' ? (item.opd || 'Dokumen') : item.type;
                    const formattedLabel = ucwords(typeLabel || '');
                    const formattedJudul = ucwords(item.judul || '');

                    li.innerHTML = `<a href="${item.url}" class="search-result-link">${formattedJudul} <span class="search-meta">(${formattedLabel})</span></a>`;

                    listContainer.appendChild(li);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                listContainer.innerHTML = '<li>Terjadi kesalahan.</li>';
            });
    }
</script>
>

</body>
{{-- load js/script.js --}}
</html>
