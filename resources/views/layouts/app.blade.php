<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'PPID Kabupaten Semarang') }}</title>

    <link rel="icon" href="{{ asset('assets/favicon_io/favicon.ico') }}" type="image/x-icon">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style-production.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">

    @stack('styles')
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.userway.org/widget.js" data-account="0DTAPuWwiZ"></script>

</head>

<x-layout.header />

<body style="display: flex; flex-direction: column; min-height: 100vh;">

    <main style="flex: 1; background-color: #e7e7e7">
        @yield('content')
    </main>
    @include('partials.footer')

    {{-- Modal Search --}}
    <x-modal-search />

    {{-- Alerts --}}
    <x-alerts />

    {{-- JS --}}
    <script src="{{ asset('assets/js/script.js') }}?v={{ app()->isLocal() ? time() : '1.0.0' }}"></script>
    <script src="{{ asset('assets/js/search.js') }}?v={{ app()->isLocal() ? time() : '1.0.0' }}"></script>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" async></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script src="{{ asset('assets/js/lightbox.min.js') }}" defer></script>

    <!-- Untuk tambahan script halaman -->
    @stack('scripts')
    @yield('scripts')

</body>
{{-- load js/script.js --}}
</html>
