<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Denda;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku'])
            ->where('status_peminjaman', 'berjalan');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama_anggota', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            })->orWhereHas('buku', function ($q) use ($search) {
                $q->where('judul_buku', 'like', "%{$search}%")
                  ->orWhere('kode_buku', 'like', "%{$search}%");
            });
        }

        $peminjamans = $query->latest()->get();

        return view('pengembalian.index', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id'
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);

        if ($peminjaman->status_peminjaman === 'selesai') {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        try {
            DB::beginTransaction();

            $tanggalDikembalikan = Carbon::today();
            $tenggatKembali = Carbon::parse($peminjaman->tenggat_kembali);
            
            $peminjaman->tanggal_dikembalikan = $tanggalDikembalikan;
            
            $jumlahHariTelat = 0;
            $totalDenda = 0;
            
            if ($tanggalDikembalikan->greaterThan($tenggatKembali)) {
                $jumlahHariTelat = $tenggatKembali->diffInDays($tanggalDikembalikan);
                $totalDenda = $jumlahHariTelat * 1000;

                Denda::create([
                    'id_peminjaman' => $peminjaman->id,
                    'jumlah_hari_telat' => $jumlahHariTelat,
                    'total_denda' => $totalDenda,
                    'status_pembayaran' => 'belum_lunas'
                ]);
            }

            $peminjaman->status_peminjaman = 'selesai';
            $peminjaman->save();

            Buku::where('id', $peminjaman->id_buku)->update(['status_buku' => 'tersedia']);

            DB::commit();

            if ($jumlahHariTelat > 0) {
                return redirect()->route('pengembalian.index')->with('success', "Buku berhasil dikembalikan. Terdapat denda keterlambatan {$jumlahHariTelat} hari sebesar Rp " . number_format($totalDenda, 0, ',', '.'));
            }

            return redirect()->route('pengembalian.index')->with('success', 'Buku berhasil dikembalikan tepat waktu.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}
