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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.userway.org/widget.js" data-account="0DTAPuWwiZ"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- Tambahkan Font Awesome CDN di bagian <head> HTML kamu -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-sV4IvJzk5BDpiYzGgxv8UGtVEiNjCzvK36nGg0Fj+V/UnxlrfjWX+93rwYXTVE9Bq9Ulz7u5/CrS2GhJ6SJLtw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
@include('partials.header')

<body>
    @yield('content')

    @include('partials.footer')
    @stack('scripts')
</body>



</html>
