<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPID Kabupaten Semarang</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon_io/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables/responsive.dataTables.min.css') }}">

    {{-- <link rel="stylesheet" href="{{ asset('assets/css/fontawesome/all.min.css') }}?v={{ time() }}"> --}}
    {{-- <link href="{{ asset('assets/css/lightbox.min.css') }}" rel="stylesheet"> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">

    <!-- ✅ Bootstrap CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">


    <!-- di layouts.app -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/fontawesome.min.css" />
    <!-- Tambahkan Font Awesome CDN di bagian <head> HTML kamu -->
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/fontawesome/fontawesome.min.css') }}" /> --}}
    <!-- Bisa di layouts/app.blade.php -->

    <script src="https://cdn.userway.org/widget.js" data-account="0DTAPuWwiZ"></script>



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
     @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif

    @if($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#d33'
            });
        </script>
    @endif
    <!-- Sebelum </body> -->
    <script src="{{ asset('assets/js/script.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" async></script>
    <script src="{{ asset('assets/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/chart.js') }}" defer></script>


<script>
    let currentAbortController = null;

    function ucwords(str) {
        return str.toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
    }

    async function fetchGuestToken() {
        try {
            const res = await fetch('/token');
            const json = await res.json();
            return json.token;
        } catch (e) {
            console.error('Gagal ambil token:', e);
            return null;
        }
    }

    async function filterSearch() {
        const query = document.getElementById('searchInput').value.trim();
        const listContainer = document.getElementById('searchList');
        listContainer.innerHTML = '';

        if (query.length < 2) return;

        // Batalkan request sebelumnya
        if (currentAbortController) {
            currentAbortController.abort();
        }
        currentAbortController = new AbortController();

        const token = await fetchGuestToken();
        if (!token) {
            listContainer.innerHTML = '<li>Token tidak tersedia.</li>';
            return;
        }

        try {
            const response = await fetch(`/data/search?q=${encodeURIComponent(query)}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                signal: currentAbortController.signal
            });

            const result = await response.json();
            const data = result.data || [];
            listContainer.innerHTML = '';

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

        } catch (error) {
            if (error.name === 'AbortError') {
                // Request dibatalkan, tidak lakukan apa-apa
                return;
            }
            console.error('Error:', error);
            listContainer.innerHTML = '<li>Terjadi kesalahan.</li>';
        }
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleBtn = document.getElementById("menu-toggle");
        const menu = document.getElementById("main-menu");

        toggleBtn.addEventListener("click", function () {
            menu.classList.toggle("active");
        });
    });
</script>
 {{-- Pastikan ini ada di bawah --}}
    @yield('scripts')
</body>
{{-- load js/script.js --}}
</html>
