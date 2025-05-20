@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Prosedur Permohonan Informasi</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <h2>Prosedur Permohonan Informasi</h2>
            <img src="{{ asset($gambar) }}" alt="Prosedur Permohonan Informasi">
        </section>

        <!-- Sidebar Berita -->
        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('partials.sidebar')
        </aside>
    </div>
</main>
@endsection