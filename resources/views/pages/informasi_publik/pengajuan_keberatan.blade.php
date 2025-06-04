@extends('layouts.app')

@section('content')
<main class="container-ppid">
    <div class="judul">
        <h1>Form Pengajuan Keberatan</h1>
    </div>

    <div class="container-section">
        <section class="isi-section">
        <!-- Form Keberatan -->
        <div class="form-keberatan">
            <form id="form-keberatan"  class="form-keberatan" enctype="multipart/form-data" novalidate>
                <div class="form-group">
                    <label for="kode_permohonan">Kode Permohonan*</label>
                    <input type="text" id="kode_permohonan" placeholder="Masukan Kode Permohonan Anda" required>
                    <small class="error-message"></small>
                </div>

                <div class="form-group">
                    <label for="nik">NIK*</label>
                    <input type="text" id="nik" placeholder="Masukan Nomor NIK Anda" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                    <small class="error-message"></small>
                </div>

                <button type="button" class="btn-cari">Cek Data Permohonan</button>

                <div class="form-group">
                    <label>Alasan Pengajuan Keberatan*</label>
                    <div class="checkbox-group" id="alasan-group" required>
                        <label><input type="checkbox" name="alasan" value="Penolakan atas permintaan informasi"> Penolakan atas permintaan informasi</label>
                        <label><input type="checkbox" name="alasan" value="Tidak ditanggapinya permintaan informasi"> Tidak ditanggapinya permintaan informasi</label>
                        <label><input type="checkbox" name="alasan" value="Tidak dipenuhinya permintaan informasi"> Tidak dipenuhinya permintaan informasi</label>
                        <label><input type="checkbox" name="alasan" value="Penyampaian informasi melebihi waktu"> Penyampaian informasi melebihi waktu</label>
                        <label><input type="checkbox" name="alasan" value="Tidak disediakannya informasi berkala"> Tidak disediakannya informasi berkala</label>
                        <label><input type="checkbox" name="alasan" value="Permintaan informasi tidak sesuai"> Permintaan informasi tidak sesuai</label>
                        <label><input type="checkbox" name="alasan" value="Pengenaan biaya tidak wajar"> Pengenaan biaya tidak wajar</label>
                    </div>
                    <small class="error-message"></small>
                </div>

                <div class="form-group">
                    <label><input type="checkbox" id="dikuasakan"> Pengajuan Keberatan Dikuasakan (Jika Ada)</label>
                </div>

                <!-- Form Data Kuasa (Tampil Saat Dicentang) -->
                <div id="data-kuasa" style="display: none;">
                    <div class="form-group">
                        <label for="nama_kuasa">Nama Lengkap*</label>
                        <input type="text" id="nama_kuasa" placeholder="Masukan Nama Kuasa Anda" required>
                        <small class="error-message"></small>
                    </div>

                    <div class="form-group">
                        <label for="alamat_kuasa">Alamat*</label>
                        <textarea id="alamat_kuasa" placeholder="Masukan Alamat Kuasa Anda" required></textarea>
                        <small class="error-message"></small>
                    </div>

                    <div class="form-group">
                        <label for="telepon_kuasa">Nomor Telepon*</label>
                        <input type="text" id="telepon_kuasa" placeholder="Masukan Nomor Telepon Kuasa Anda" required>
                        <small class="error-message"></small>
                    </div>

                    <div class="form-group file-upload-box">
                        <label>Upload Identitas Kuasa*</label>
                        <div class="upload-area">
                            <input type="file" id="identitas_kuasa" required>
                            <small class="error-message"></small>
                            <div class="upload-text">
                                <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                <p>Upload Identitas Kuasa<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                            </div>
                        </div>
                    </div>

                    <div class="form-group file-upload-box">
                        <label>Upload Surat Kuasa*</label>
                        <div class="upload-area">
                            <input type="file" id="surat_kuasa" required>
                            <small class="error-message"></small>
                            <div class="upload-text">
                                <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                                <p>Upload Surat Kuasa<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kronologi">Kronologi*</label>
                    <textarea id="kronologi" placeholder="Masukan Kronologi Keberatan Anda" required></textarea>
                    <small class="error-message"></small>
                </div>

                <div class="form-group file-upload-box">
                    <label>Upload Surat Keberatan</label>
                    <div class="upload-area">
                        <input type="file" id="surat_keberatan">
                        <div class="upload-text">
                            <img src="{{ asset('img/icon/upload.png') }}" width="60" alt="Upload">
                            <p>Upload Surat Keberatan<br><strong>atau drag file</strong><br><small>Max 5 MB</small></p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-ajukan">Ajukan Keberatan</button>
            </form>
        </div>
     </section>
        <!-- Sidebar Berita -->
        <aside class="sidebar-kanan">
            <h2>Berita</h2>
            @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
        </aside>
    </div>

</main>

<script>
    document.getElementById('dikuasakan').addEventListener('change', function () {
        const dataKuasa = document.getElementById('data-kuasa');
        if(this.checked) {
            dataKuasa.style.display = 'block';
            // Set required attributes when visible
            dataKuasa.querySelectorAll('input, textarea').forEach(el => {
                el.setAttribute('required', 'required');
            });
        } else {
            dataKuasa.style.display = 'none';
            // Remove required and clear errors
            dataKuasa.querySelectorAll('input, textarea').forEach(el => {
                el.removeAttribute('required');
                el.classList.remove('error');
                el.nextElementSibling.textContent = '';
            });
        }
    });

    document.getElementById('form-keberatan').addEventListener('submit', function(e) {
        e.preventDefault();

        let isValid = true;

        // Bersihkan semua error dulu
        this.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        this.querySelectorAll('input, textarea').forEach(el => el.classList.remove('error'));

        // Validasi input dan textarea wajib (yang punya atribut required)
        this.querySelectorAll('input[required], textarea[required]').forEach(input => {
            if(!input.value.trim()) {
                isValid = false;
                input.classList.add('error');
                input.nextElementSibling.textContent = 'Bagian ini harus diisi';
            }
        });

        // Validasi checkbox alasan pengajuan (minimal satu harus dicentang)
        const alasanGroup = document.getElementById('alasan-group');
        const checkboxes = alasanGroup.querySelectorAll('input[type="checkbox"]');
        const checked = Array.from(checkboxes).some(chk => chk.checked);
        if(!checked) {
            isValid = false;
            alasanGroup.nextElementSibling.textContent = 'Bagian ini harus diisi';
        } else {
            alasanGroup.nextElementSibling.textContent = '';
        }

        if(isValid) {
            // Form valid, lanjut submit (bisa ganti dengan ajax, dll)
            alert('Form berhasil disubmit!');
            this.submit();
        }
    });
</script>
@endsection
