# EcoBank - Sistem Pengelolaan Bank Sampah Digital

EcoBank adalah aplikasi berbasis web yang dirancang untuk membantu masyarakat menukarkan sampah yang dapat didaur ulang menjadi saldo atau poin. Aplikasi ini memiliki 3 aktor utama: Admin, Petugas Bank Sampah, dan Masyarakat.

## Fitur Utama
- **Masyarakat**: Daftar akun, ajukan setoran sampah, tukar poin dengan hadiah, lihat riwayat.
- **Petugas**: Menimbang sampah, konversi otomatis ke saldo/poin, melihat jadwal tugas.
- **Admin**: Kelola kategori sampah, jadwal, katalog hadiah, dan ekspor laporan (CSV).

## Teknologi yang Digunakan
- **Frontend**: HTML5, Tailwind CSS (CDN), Vanilla JavaScript
- **Backend**: PHP Native
- **Database**: MySQL

## Cara Instalasi (Local)
1. Clone repo ini ke folder `htdocs` XAMPP kamu.
2. Buka `phpMyAdmin`, buat database baru bernama `ecobank`.
3. Import file database (jika ada) atau jalankan query SQL pembuatan tabel.
4. Buka file `api/config.php` dan sesuaikan kredensial database (`DB_USER`, `DB_PASS`).
5. Buka browser dan akses `http://localhost/ecobank`.

## Akun Demo
- **Admin**: `admin@ecobank.id` | Pass: `admin123`
- **Petugas**: `petugas@ecobank.id` | Pass: `petugas123`
- **Masyarakat**: `warga@ecobank.id` | Pass: `warga123`
