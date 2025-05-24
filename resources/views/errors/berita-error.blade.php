@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1 class="text-3xl font-bold mb-8 text-center">Kesalahan Memuat Berita</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="rounded-xl shadow-md overflow-hidden bg-white hover:shadow-xl transition">
                    <h2 class="text-2xl font-semibold mb-3">Gagal Memuat Berita !</h2>
                    <div class="p-6">
                        <p class="text-sm text-gray-500 mb-2">

                        </p>
                        <div class="prose lg:prose-xl max-w-none">
                            Mohon maaf, terjadi kesalahan saat mengambil data berita. Silakan coba beberapa saat lagi.
                        </div>

                        <a href="{{ url()->previous() }}"
                            class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Kembali
                        </a>

                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
