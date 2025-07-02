<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Terjadi Kesalahan')</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: 'error',
            title: @json(trim(View::getSections()['title'] ?? 'Error')),
            text: @json(trim(View::getSections()['message'] ?? 'Halaman yang Anda cari tidak ditemukan.')),
            confirmButtonText: 'Kembali',
        }).then(() => {
            window.history.back();
            // window.location.href = "{{ route('home') }}";
        });
    </script>
</body>

</html>
