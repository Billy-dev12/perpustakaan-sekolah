# 📚 Sistem Informasi Perpustakaan Sekolah

Aplikasi web untuk mengelola koleksi buku, data anggota (siswa), transaksi peminjaman & pengembalian, serta laporan perpustakaan sekolah.

Dibangun menggunakan **Laravel 11**, **Blade Templating**, dan **AdminLTE v3**.

---

## ✨ Fitur Utama

| Fitur | Admin | Petugas |
|---|:---:|:---:|
| Login & Logout | ✅ | ✅ |
| Dashboard Statistik | ✅ | ✅ |
| CRUD Data Buku | ✅ | ✅ |
| CRUD Data Anggota | ✅ | ✅ |
| Transaksi Peminjaman | ✅ | ✅ |
| Transaksi Pengembalian | ✅ | ✅ |
| Riwayat Transaksi | ✅ | ✅ |
| Hitung Denda Otomatis | ✅ | ✅ |
| Laporan & Export PDF | ✅ | ❌ |

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 8.2+, Laravel 11
- **Frontend**: Blade, Bootstrap 5, AdminLTE v3
- **Database**: MySQL / MariaDB
- **Library PDF**: barryvdh/laravel-dompdf

---

## ⚙️ Cara Setup & Instalasi

### Prasyarat
Pastikan komputer kamu sudah terinstal:
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Git

---

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/perpustakaan-sekolah.git
cd perpustakaan-sekolah
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Salin File Konfigurasi

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buka file `.env`, lalu sesuaikan bagian berikut dengan pengaturan database kamu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

> **Catatan untuk MariaDB (Arch Linux):** Konfigurasi di atas mungkin perlu disesuaikan dengan socket yang digunakan. Pastikan service MariaDB sudah berjalan dengan `sudo systemctl start mariadb`.

### 6. Buat Database

Buat database baru di MySQL/MariaDB dengan nama `perpustakaan_sekolah`:

```sql
CREATE DATABASE perpustakaan_sekolah;
```

### 7. Jalankan Migrasi & Seeder

Perintah ini akan membuat semua tabel dan mengisi data awal (user + data dummy buku & anggota):

```bash
php artisan migrate --seed
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses: **http://127.0.0.1:8000**

---

## 🔑 Akun Default

Setelah menjalankan seeder, gunakan akun berikut untuk login:

| Role | Username | Password |
|---|---|---|
| **Admin** | `admin` | `password` |
| **Petugas** | `petugas` | `password` |

---

## 🗄️ Struktur Database

```
users           — Data pengguna (admin & petugas)
anggota         — Data anggota / siswa
buku            — Data koleksi buku
peminjaman      — Transaksi peminjaman buku
denda           — Catatan denda keterlambatan
```

### Relasi Antar Tabel

```
users       ──< peminjaman
anggota     ──< peminjaman
buku        ──< peminjaman >── denda
```

---

## 🔄 Alur Penggunaan Aplikasi

### Alur Peminjaman Buku
```
1. Petugas login ke sistem
2. Pilih menu Transaksi → Peminjaman
3. Klik "Pinjam Buku Baru"
4. Pilih Anggota (Siswa) yang meminjam
5. Pilih Buku yang tersedia
6. Klik "Proses Peminjaman"
   ↳ Sistem otomatis mencatat:
     - Tanggal Pinjam = Hari ini
     - Tenggat Kembali = +7 hari
     - Status Buku berubah → "Dipinjam"
```

### Alur Pengembalian & Denda
```
1. Petugas pilih menu Transaksi → Pengembalian
2. Cari nama siswa atau judul buku menggunakan kotak pencarian
3. Klik tombol "Kembalikan" pada baris yang sesuai
   ↳ Sistem otomatis mengecek:
     - Apakah dikembalikan TEPAT WAKTU atau TELAT?

   [Tepat Waktu] → Status berubah ke "Selesai", tidak ada denda.

   [Telat] → Sistem menghitung:
     Denda = (Jumlah Hari Telat) × Rp 1.000
     Contoh: Telat 3 hari → Denda Rp 3.000
     Catatan denda otomatis tersimpan di database.
```

### Alur Cetak Laporan (Khusus Admin)
```
1. Admin login ke sistem
2. Pilih menu Laporan → Cetak Laporan
3. Pilih jenis laporan yang diinginkan:
   - Laporan Buku     → Daftar seluruh koleksi buku
   - Laporan Peminjaman → Bisa difilter berdasarkan tanggal
   - Laporan Denda    → Rekap denda + total keseluruhan
4. Klik "Cetak PDF" → File PDF otomatis terbuka di tab baru
```

---

## 📂 Struktur Folder Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BukuController.php
│   │   ├── AnggotaController.php
│   │   ├── PeminjamanController.php
│   │   ├── PengembalianController.php
│   │   ├── LaporanController.php
│   │   └── DashboardController.php
│   ├── Middleware/
│   │   └── RoleMiddleware.php      ← Middleware role admin/petugas
│   └── Requests/
│       ├── BukuRequest.php          ← Validasi form buku
│       ├── AnggotaRequest.php       ← Validasi form anggota
│       └── PeminjamanRequest.php    ← Validasi form peminjaman
├── Models/
│   ├── User.php
│   ├── Buku.php
│   ├── Anggota.php
│   ├── Peminjaman.php
│   └── Denda.php
database/
├── migrations/     ← Skema tabel database
└── seeders/
    ├── UserSeeder.php          ← Data user default
    └── DataDummySeeder.php     ← Data awal buku & anggota
resources/views/
├── layouts/app.blade.php   ← Template utama (AdminLTE)
├── auth/                   ← Halaman login
├── dashboard/
├── buku/
├── anggota/
├── peminjaman/
├── pengembalian/
└── laporan/
routes/
└── web.php                 ← Definisi semua route
```

---

## 🚀 Tips untuk Developer

- **Menambah Kelas Baru**: Edit array `$list_kelas` di file `anggota/create.blade.php` dan `anggota/edit.blade.php`.
- **Mengubah Denda per Hari**: Cari angka `1000` di `PengembalianController.php` dan ganti dengan nominal yang diinginkan.
- **Mengubah Lama Peminjaman**: Cari `.addDays(7)` di `PeminjamanController.php` dan ubah angkanya.
- **Reset Database**: Jalankan `php artisan migrate:fresh --seed` untuk menghapus semua data dan mengisi ulang dari awal.

---

## 📝 Lisensi

Proyek ini dibuat untuk keperluan **Tugas Akhir** Sekolah. Bebas digunakan dan dimodifikasi.
