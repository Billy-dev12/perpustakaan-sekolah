<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'id_anggota',
        'id_buku',
        'id_user',
        'tanggal_pinjam',
        'tenggat_kembali',
        'tanggal_dikembalikan',
        'status_peminjaman',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function denda()
    {
        return $this->hasOne(Denda::class, 'id_peminjaman');
    }
}
