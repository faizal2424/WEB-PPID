@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Prosedur Penyelesaian Sengketa</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
            <h2>Prosedur Penyelesaian Sengketa</h2>
            <img src="{{ asset($gambar) }}" alt="Prosedur Penyelesaian Sengketa">
        </section>

        <!-- Sidebar Berita -->
        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('partials.sidebar')
        </aside>
    </div>
</main>
@endsection