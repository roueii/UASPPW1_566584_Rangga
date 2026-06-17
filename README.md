# Sejenak Rasa - Nasi Ayam Bakar Nikmat 🍗

Aplikasi Web Pemesanan Kuliner Restoran **Sejenak Rasa** dengan Panel Admin Terintegrasi. Dibuat untuk memenuhi proyek UAS mata kuliah Praktikum Basis Data (PBD) dan Praktikum Pemrograman Web (PPW).

---

## 🌟 Fitur Utama

1. **Katalog Menu & Pemesanan Pelanggan**:
   - Menampilkan daftar menu hidangan lezat dalam bentuk card responsif.
   - Fitur **Pencarian (Search)** nama menu secara dinamis.
   - Fitur **Paginasi (Pagination)** sederhana (6 item per halaman).
   - Fitur Keranjang Belanja (Cart) interaktif berbasis AJAX jQuery.
   - Form Checkout dengan **Validasi Sisi Klien menggunakan Native JavaScript**.

2. **Panel Admin (Control Panel)**:
   - Dashboard Statistik Ringkasan Pendapatan Harian (View 1) & Peringatan Stok Kritis (View 2).
   - Riwayat 10 Pesanan Terbaru menggunakan **Kueri SQL Kompleks (JOIN 5 Tabel)**.
   - CRUD Menu Hidangan Lengkap (Tambah, Edit, Hapus) dengan fitur upload gambar.
   - Konfirmasi JavaScript (`confirm()`) sebelum menyimpan edit atau menghapus menu.
   - Manajemen Status Pesanan dan Status Pembayaran Pelanggan.

3. **Keamanan & Standar Teknis**:
   - Integrasi Bootstrap 5 secara hibrida (menjaga visual kustomisasi asli tetap indah).
   - Pemisahan file konfigurasi database utama (`config.php` di root direktori).
   - Enkripsi password menggunakan `password_hash()` (bcrypt) & verifikasi `password_verify()`.
   - Pencegahan XSS dengan filter input keluaran `htmlspecialchars()`.
   - Penggunaan **PDO Prepared Statements** untuk mencegah SQL Injection.

---

## 🛠️ Cara Menjalankan Proyek

### 1. Prasyarat
*   Laragon (direkomendasikan) atau XAMPP yang terpasang di Windows.
*   Web server Apache & database server MySQL aktif.

### 2. Langkah Instalasi & Setup

1.  **Clone / Ekstrak Proyek**:
    Letakkan folder proyek ini ke dalam direktori root server Anda, misalnya:
    *   Laragon: `C:\laragon\www\UAS PBD X PPW\`
    *   XAMPP: `C:\xampp\htdocs\UAS PBD X PPW\`

2.  **Konfigurasi Database**:
    *   Buka **phpMyAdmin** atau koneksi client database Anda (HeidiSQL, DBeaver, dll).
    *   Buat database baru dengan nama: `sejenak_rasa`.
    *   Eksekusi script database yang berada di dalam folder `/Query` dengan urutan sebagai berikut:
        1.  `1_ddl_migration.sql` (Membuat skema tabel)
        2.  `2_views_functions_triggers.sql` (Membuat views, functions, & triggers database)
        3.  `3_sample_data.sql` (Mengisi data contoh default)
        *   *(Opsional)* File `4_complex_queries.sql` berisi contoh kueri join kompleks yang digunakan dalam aplikasi.

3.  **Setup Kredensial Database**:
    *   Salin file `config.php.example` di root direktori, lalu ganti namanya menjadi `config.php`.
    *   Buka `config.php` dan sesuaikan pengaturan host, nama database, username, dan password MySQL Anda jika berbeda dari default Laragon.

4.  **Akses Aplikasi via Web Browser**:
    Buka browser Anda dan akses tautan berikut:
    *   Halaman Utama Pelanggan: `http://localhost/UAS PBD X PPW/UAS PBD X PPW/`
    *   Halaman Dashboard Admin: `http://localhost/UAS PBD X PPW/UAS PBD X PPW/admin/`
    *   **Akun Login Admin**:
        *   *Username*: `admin`
        *   *Password*: `admin123`

---

## 📁 Struktur Folder Proyek

```text
UAS PBD X PPW/
│
├── admin/                  # Halaman pengelolaan sistem oleh admin (Dashboard, Menu, Orders)
├── assets/                 # Aset statis aplikasi
│   ├── css/                # Stylesheet kustom (style.css)
│   ├── images/             # Gambar & logo statis (mock QRIS, logo resto)
│   └── js/                 # Skrip logika JavaScript (app.js & admin_validation.js)
│
├── config/                 # Folder konfigurasi lama
│   └── db.php              # Wrapper untuk menyertakan config.php dari root
│
├── includes/               # Template re-usable header & footer
├── uploads/                # Direktori penyimpanan file unggahan (dinonaktifkan di Git)
│   ├── menu/               # Foto menu hidangan yang diunggah
│   └── payments/           # Gambar bukti transfer pembayaran dari pelanggan
│
├── Query/                  # Berkas SQL DDL, DML, Seeder, dan Kueri Kompleks
│
├── config.php              # Konfigurasi koneksi PDO utama (sensitif, diabaikan Git)
├── config.php.example      # Template panduan konfigurasi database
├── index.php               # Halaman beranda utama pelanggan
├── menu.php                # Katalog hidangan pelanggan (Search & Pagination)
├── cart.php                # Halaman keranjang belanja pelanggan (Validasi Form JS)
├── checkout.php            # File pemrosesan transaksi pesanan baru
├── payment.php             # Halaman petunjuk & konfirmasi pembayaran
└── README.md               # Dokumentasi panduan proyek
```
