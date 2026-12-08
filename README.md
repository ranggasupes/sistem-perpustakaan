# 📚 PustakaPro — Sistem Informasi Perpustakaan

**Kelompok 6 | Sistem Informasi**

PustakaPro merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan perpustakaan secara digital. Aplikasi ini menyediakan fasilitas pengelolaan koleksi buku, kategori, data anggota, peminjaman, pengembalian, serta laporan aktivitas perpustakaan.

PustakaPro dirancang dengan dua jenis hak akses, yaitu Admin dan Anggota. Admin bertanggung jawab dalam mengelola data serta aktivitas perpustakaan, sedangkan anggota dapat melihat katalog, mencari buku, dan mengajukan peminjaman melalui aplikasi.

## ✨ Fitur Utama

### 1. Admin
- **Dashboard Admin:** Menampilkan ringkasan informasi dan aktivitas perpustakaan.
- **Pengelolaan Data Buku:** Menambahkan, melihat, mengubah, dan menghapus koleksi buku.
- **Pengelolaan Kategori:** Mengelola kategori atau genre buku.
- **Pengelolaan Data Anggota:** Melihat dan mengelola informasi anggota perpustakaan.
- **Pengelolaan Peminjaman:** Memantau dan memproses pengajuan peminjaman buku.
- **Pengelolaan Pengembalian:** Mencatat pengembalian, keterlambatan, dan denda.
- **Laporan Perpustakaan:** Menampilkan informasi transaksi dan aktivitas perpustakaan.
- **Log Aktivitas:** Mencatat aktivitas yang dilakukan dalam sistem.

### 2. Anggota
- **Dashboard Anggota:** Menampilkan ringkasan informasi peminjaman.
- **Katalog Buku:** Melihat koleksi buku yang tersedia.
- **Pencarian Buku:** Mencari buku berdasarkan judul, penulis, penerbit, dan ISBN.
- **Filter Kategori:** Menyaring koleksi berdasarkan kategori atau genre.
- **Detail Buku:** Melihat informasi lengkap mengenai buku.
- **Pengajuan Peminjaman:** Mengajukan peminjaman buku melalui aplikasi.
- **Riwayat Peminjaman:** Memantau status dan riwayat transaksi peminjaman.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman utama |
| CodeIgniter 4 | Framework pengembangan aplikasi |
| MySQL | Sistem manajemen basis data |
| HTML5 | Struktur halaman web |
| CSS3 | Pengaturan tampilan aplikasi |
| JavaScript | Interaksi pada halaman web |
| Bootstrap 5 | Framework antarmuka pengguna |
| SweetAlert2 | Notifikasi dan konfirmasi |
| Git & GitHub | Pengelolaan versi kode |
| GitHub Actions | Otomatisasi pemeriksaan aplikasi |

## 📋 Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:
- PHP yang sesuai dengan kebutuhan CodeIgniter 4.
- Composer.
- MySQL.
- Web server lokal seperti Laragon.
- Git.
- Browser web.

## 🚀 Instalasi dan Menjalankan Aplikasi

1. **Clone Repository**

   ```bash
   git clone https://github.com/ranggasupes/sistem-perpustakaan.git
   ```

2. **Masuk ke Direktori Proyek**

   ```bash
   cd sistem-perpustakaan
   ```

3. **Install Dependency**

   ```bash
   composer install
   ```

4. **Konfigurasi Environment**

   Salin file `env` menjadi `.env`, kemudian sesuaikan konfigurasi aplikasi dan database.

   ```bash
   copy env .env
   ```

5. **Konfigurasi Database**

   Buat database dengan nama:

   ```sql
   CREATE DATABASE db_perpustakaan;
   ```

   Selanjutnya, sesuaikan konfigurasi database pada file `.env`:

   ```ini
   database.default.hostname = 127.0.0.1
   database.default.database = db_perpustakaan
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

6. **Jalankan Migration**

   ```bash
   php spark migrate
   ```

7. **Jalankan Seeder (Jika Diperlukan)**

   ```bash
   php spark db:seed GenreSeeder
   php spark db:seed BukuSeeder
   ```

   Pastikan nama dan urutan seeder sesuai dengan file yang tersedia pada proyek.

8. **Jalankan Aplikasi**

   ```bash
   php spark serve
   ```

   Buka browser dan akses:

   ```text
   http://localhost:8080
   ```

## 🔄 GitHub Actions

PustakaPro menggunakan GitHub Actions untuk melakukan pemeriksaan otomatis terhadap kode aplikasi. Workflow dijalankan ketika terdapat perubahan kode pada branch `main` atau `flesh`, serta ketika terdapat *Pull Request* menuju branch `main`.

Pemeriksaan meliputi:
- Validasi konfigurasi Composer.
- Instalasi dependency.
- Pemeriksaan sintaks PHP.
- Pemeriksaan daftar route CodeIgniter.
- Menjalankan PHPUnit apabila konfigurasi pengujian tersedia.

## 👥 Identitas Kelompok

**Kelompok 6**

| No. | Nama Anggota | NIM |
|---|---|---|
| 1 | Kinanty Putri Aulia | F5212510004 |
| 2 | Patimah Azzahra | F5212510006 |
| 3 | Amandita Isyana Putri | F5212510017 |
| 4 | Flesh Exel Saputra Tangkidi | F5212510021 |
| 5 | Rosaria Reflin Gala | F5212510029 |
| 6 | Rangga Ferdi Kurniawan | F5212510032 |

## 📂 Repository

Source code aplikasi PustakaPro dapat diakses melalui GitHub:

https://github.com/ranggasupes/sistem-perpustakaan

---

**PustakaPro — Mengelola Perpustakaan Menjadi Lebih Mudah dan Terorganisasi.**

Dikembangkan oleh Kelompok 6.