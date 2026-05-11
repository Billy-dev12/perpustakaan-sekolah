<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Denda;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function cetakBuku()
    {
        $bukus = Buku::orderBy('kode_buku')->get();
        $pdf = Pdf::loadView('laporan.pdf_buku', compact('bukus'));
        return $pdf->stream('laporan_buku.pdf');
    }

    public function cetakPeminjaman(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku']);
        
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pinjam', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        $peminjamans = $query->latest()->get();
        $pdf = Pdf::loadView('laporan.pdf_peminjaman', compact('peminjamans'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->stream('laporan_peminjaman.pdf');
    }

    public function cetakDenda()
    {
        $dendas = Denda::with(['peminjaman.anggota', 'peminjaman.buku'])->latest()->get();
        $pdf = Pdf::loadView('laporan.pdf_denda', compact('dendas'));
        return $pdf->stream('laporan_denda.pdf');
    }
}
