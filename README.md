# 🌐 Webpages PPID Kabupaten Semarang

Selamat datang di repositori **Webpages PPID Kabupaten Semarang** — sebuah sistem web yang dirancang untuk menyediakan layanan informasi publik secara transparan, akuntabel, dan mudah diakses oleh masyarakat.

## 📌 Tentang PPID

**Pejabat Pengelola Informasi dan Dokumentasi (PPID)** adalah pihak yang bertanggung jawab dalam penyediaan, penyimpanan, pendokumentasian, dan pelayanan informasi publik sesuai dengan amanat **Undang-Undang Keterbukaan Informasi Publik (UU No. 14 Tahun 2008)**.

Website ini bertujuan untuk menjadi sarana utama pelayanan informasi publik Kabupaten Semarang.

## 🧩 Fitur Utama

- 🔍 **Permohonan Informasi Publik** — Pengajuan informasi secara online.
- 🗃️ **Dokumen Berkala, Serta Merta, dan Setiap Saat** — Kategori informasi publik yang dapat diakses.
- 🧾 **Daftar Informasi Publik (DIP)** — Informasi yang tersedia secara terbuka.
- 👥 **Profil PPID & SOP Layanan** — Informasi tentang struktur dan prosedur layanan PPID.
- 📰 **Berita dan Artikel Terkait Keterbukaan Informasi**.
- 📥 **Unduhan Dokumen** — Format PDF, Excel, dll.
- 📊 **Statistik Permohonan** — Statistik real-time dan grafik.

## 🚀 Teknologi yang Digunakan

- Backend: **Yii2 Framework (PHP)**
- Frontend: **Svelte 5 (Modern Frontend SPA)**
- Database: **MySQL**
- REST API: **JSON API untuk integrasi dinamis**
- Deployment: **Apache / Nginx**

## 🛠️ Instalasi dan Penggunaan Lokal

```bash
git clone https://github.com/wisnuagungpro/ppid_webpages.git
cd ppid_webpages
composer install
cp .env.example .env
# Edit konfigurasi database di .env
php yii migrate
php yii serve
