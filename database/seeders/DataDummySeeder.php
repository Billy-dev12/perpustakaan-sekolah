<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Database\Seeder;

class DataDummySeeder extends Seeder
{
    public function run(): void
    {
        Anggota::insert([
            ['nis' => '1001', 'nama_anggota' => 'Andi Susanto', 'kelas' => 'X PPLG', 'created_at' => now(), 'updated_at' => now()],
            ['nis' => '1002', 'nama_anggota' => 'Budi Raharjo', 'kelas' => 'XI PPLG', 'created_at' => now(), 'updated_at' => now()],
            ['nis' => '1003', 'nama_anggota' => 'Citra Lestari', 'kelas' => 'XII TMS', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Buku::insert([
            ['kode_buku' => 'BK001', 'judul_buku' => 'Belajar Laravel untuk Pemula', 'pengarang' => 'Taylor Otwell', 'penerbit' => 'Informatika', 'tahun_terbit' => 2023, 'stok' => 5, 'status_buku' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['kode_buku' => 'BK002', 'judul_buku' => 'Mastering Bootstrap 5', 'pengarang' => 'Mark Otto', 'penerbit' => 'Elex Media', 'tahun_terbit' => 2022, 'stok' => 3, 'status_buku' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['kode_buku' => 'BK003', 'judul_buku' => 'Dasar Rekayasa Perangkat Lunak', 'pengarang' => 'Roger Pressman', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2021, 'stok' => 10, 'status_buku' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
