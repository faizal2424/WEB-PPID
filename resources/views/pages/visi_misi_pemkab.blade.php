@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>Visi dan Misi Pemerintah Kabupaten Semarang</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>Visi</h2>
                <p>
                    “Bersatu, Berdaulat, Berkepribadian, Sejahtera dan Mandiri (BERDIKARI), dengan Semangat Gotong Royong,
                    berdasarkan Pancasila dalam Bingkai Negara Kesatuan Republik Indonesia yang ber-Bhinneka tunggal Ika “
                </p>

                <h2>Misi</h2>
                <ol>
                    <li>Meningkatkan kualitas SDM Unggul yang Beriman dan Bertaqwa kepada Tuhan yang Maha Esa,
                        Berkepribadian serta Menguasai Ilmu Pengetahuan dan Teknologi</li>
                    <li>Meningkatkan Kemandirian Perekonomian Daerah yang berbasis pada Industri, Pertanian, Pariwisata
                        (INTANPARI), Perdagangan, Jasa serta sektor lain yang Berwawasan Lingkungan</li>
                    <li>Meningkatkan Pemerintahan yang baik, bersih, Demokratis dan Bertanggung Jawab, didukung oleh
                        Aparatur yang Kompeten dan Profesional</li>
                    <li>Meningkatkan Pemerataan Pembangunan guna menunjang Pengembangan Wilayah, Penyediaan Pelayanan Dasar
                        dan Pertumbuhan Ekonomi Daerah</li>
                    <li>Meningkatkan kepastian Hukum, penegakan HAM, mewujudkan Kesetaraan dan Keadilan Gender, serta
                        Perlindungan Anak di semua Bidang Pembangunan</li>
                    <li>Meningkatkan Pengelolaan SDA dan Lingkungan Hidup dengan tetap menjaga kelestariannya</li>
                    <li>Meningkatkan Pemberdayaan Pemuda, Olahraga serta melestarikan seni dan Budaya Lokal</li>
                </ol>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>Berita</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
