# Aplikasi Manajemen Tugas Laravel

## Identitas Mahasiswa

* Nama : Deseri Lahagu
* NIM : 202359201040

## Deskripsi Aplikasi

Aplikasi Manajemen Tugas merupakan aplikasi berbasis Laravel yang digunakan untuk mencatat dan mengelola tugas harian.

## Fitur

* Menampilkan daftar tugas
* Menambah tugas baru
* Mengedit tugas yang belum selesai
* Menghapus tugas yang belum selesai
* Menandai tugas sebagai selesai
* Menampilkan daftar tugas yang telah selesai
* Menampilkan laporan jumlah tugas berdasarkan tanggal

## Teknologi yang Digunakan

* Laravel 13
* PHP 8.4
* SQLite
* Bootstrap

## Cara Menjalankan Aplikasi

1. Clone repository

```bash
git clone https://github.com/Deserilahagu/perbaikan_nilai.git
```

2. Masuk ke folder project

```bash
cd perbaikan_nilai
```

3. Install dependency

```bash
composer install
```

4. Salin file environment

```bash
cp .env.example .env
```

5. Generate application key

```bash
php artisan key:generate
```

6. Jalankan migrasi database

```bash
php artisan migrate
```

7. Jalankan server

```bash
php artisan serve
```

## Hak Cipta

Kode sumber aplikasi ini dibuat oleh Deseri Lahagu pada tahun 2026 untuk mengerjakan soal UTS Pemrograman Web II.
