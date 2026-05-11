<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Denda;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $peminjamanAktif = Peminjaman::where('status_peminjaman', 'berjalan')->count();
        $dendaBelumLunas = Denda::where('status_pembayaran', 'belum_lunas')->sum('total_denda');

        return view('dashboard.index', compact(
            'totalBuku', 
            'totalAnggota', 
            'peminjamanAktif', 
            'dendaBelumLunas'
        ));
    }
}
