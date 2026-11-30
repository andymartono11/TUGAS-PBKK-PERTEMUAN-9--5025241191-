# Implementasi Framework CodeIgniter

| Identitas | Keterangan |
| --- | --- |
| Nama | Antonius Andy Martono |
| NRP | 5025241191 |
| Kelas | PBKK-C |
| Pertemuan | 9 |

## Tujuan

Latihan ini menerapkan pola MVC CodeIgniter melalui halaman sambutan biodata dan Sistem Informasi Akademik (SIAKAD). Pengguna dapat melihat daftar mahasiswa, mata kuliah, dan Kartu Rencana Studi (KRS), serta menambah, mengubah, dan menghapus data mahasiswa.

## Teknologi

- PHP 8.2 (XAMPP) dan Composer
- CodeIgniter 3.1.13
- SQLite melalui PDO
- Bootstrap 5 dan CSS untuk tampilan

## Arsitektur

| Bagian | Peran |
| --- | --- |
| `public/index.php` | Titik masuk aplikasi yang memuat CodeIgniter. |
| `application/config/routes.php` | Menetapkan halaman awal biodata dan rute SIAKAD. |
| `application/controllers/Biodata.php` | Meneruskan identitas mahasiswa ke view biodata. |
| `application/controllers/Siakad.php` | Menangani tampilan SIAKAD, validasi formulir, dan aksi perubahan data. |
| `application/models/Mahasiswa_model.php` | Membaca, menyimpan, dan menghapus data melalui PDO, termasuk menampilkan KRS dari relasi mahasiswa dan mata kuliah. |
| `application/views/` | Merender biodata, formulir, serta tabel SIAKAD. |
| `data/schema.sql` dan `data/seed.sql` | Mendefinisikan struktur database dan data awal demo. |

## Menjalankan aplikasi

1. Siapkan PHP XAMPP dan Composer. Ekstensi PHP yang digunakan mencakup `mbstring`, `pdo_sqlite`, dan `zip` untuk ekstraksi paket Composer.
2. Buka PowerShell di folder tugas dan jalankan perintah berikut.

   ```powershell
   $env:Path = "C:\xampp\php;$env:Path"
   composer install
   php setup-database.php
   php -S localhost:8000 -t public
   ```

   Jika memakai Composer PHAR dan ZIP belum aktif, jalankan perintah instalasi berikut sebagai pengganti `composer install`. Contoh ini memakai PHAR yang disimpan saat proses setup.

   ```powershell
   php -d extension=zip (Join-Path $env:TEMP 'pbkk-composer.phar') install
   ```

3. Buka [halaman biodata](http://localhost:8000/) dan pilih **Buka SIAKAD**. Skrip setup membuat database SQLite lokal serta mengisi data awal saat pertama dijalankan.

## Demo

[Buka atau unduh video demo Pertemuan 9](./img/video_Demo.mp4).

Untuk mencoba aplikasi, buka biodata lalu masuk ke SIAKAD. Buka formulir **Tambah mahasiswa**, masukkan NRP 10 digit yang belum terdaftar, lalu simpan. Gunakan **Ubah** dan **Hapus** pada baris yang baru dibuat. Bagian **Mata kuliah** dan **KRS** menampilkan data akademik yang sudah disiapkan.

## Referensi

- [Fajar Baskoro — Pengenalan Framework Code Igniter](https://fajarbaskoro.blogspot.com/2019/02/pbkk-2-pengenalan-framework-code-igniter.html)
- [Dokumentasi CodeIgniter 3](https://codeigniter.com/userguide3/)
- [SIAKAD pada materi tugas](https://github.com/awokowkw/PBKK-C/tree/main/SiakadCI)