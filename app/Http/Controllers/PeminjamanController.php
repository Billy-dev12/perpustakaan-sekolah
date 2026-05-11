<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\PeminjamanRequest;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku', 'user'])
            ->where('status_peminjaman', 'berjalan');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama_anggota', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            })->orWhereHas('buku', function ($q) use ($search) {
                $q->where('judul_buku', 'like', "%{$search}%")
                  ->orWhere('kode_buku', 'like', "%{$search}%");
            })->where('status_peminjaman', 'berjalan'); // keep it to berjalan
        }

        $peminjamans = $query->latest()->get();
            
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function riwayat(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku', 'user', 'denda']);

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

        // Tampilkan 50 riwayat terbaru agar tidak terlalu berat jika data banyak
        $riwayats = $query->latest()->limit(50)->get();
            
        return view('peminjaman.riwayat', compact('riwayats'));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama_anggota')->get();
        $bukus = Buku::where('status_buku', 'tersedia')->orderBy('judul_buku')->get();
        
        return view('peminjaman.create', compact('anggotas', 'bukus'));
    }

    public function store(PeminjamanRequest $request)
    {
        $buku = Buku::findOrFail($request->id_buku);

        if ($buku->status_buku !== 'tersedia') {
            return back()->with('error', 'Buku sedang tidak tersedia (dipinjam).')->withInput();
        }

        $peminjamanAktif = Peminjaman::where('id_anggota', $request->id_anggota)
            ->where('id_buku', $request->id_buku)
            ->where('status_peminjaman', 'berjalan')
            ->exists();

        if ($peminjamanAktif) {
            return back()->with('error', 'Anggota ini sedang meminjam buku yang sama dan belum dikembalikan.')->withInput();
        }

        try {
            DB::beginTransaction();

            Peminjaman::create([
                'id_anggota' => $request->id_anggota,
                'id_buku' => $request->id_buku,
                'id_user' => auth()->id(),
                'tanggal_pinjam' => Carbon::today(),
                'tenggat_kembali' => Carbon::today()->addDays(7),
                'status_peminjaman' => 'berjalan',
            ]);

            $buku->update(['status_buku' => 'dipinjam']);

            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    public function simulasiTelat(Peminjaman $peminjaman)
    {
        // Ubah tanggal pinjam dan tenggat kembali menjadi 10 hari yang lalu (sehingga telat 3 hari)
        $peminjaman->update([
            'tanggal_pinjam' => Carbon::today()->subDays(10),
            'tenggat_kembali' => Carbon::today()->subDays(3)
        ]);

        return back()->with('success', 'Simulasi berhasil: Tanggal peminjaman telah dimundurkan sehingga berstatus Telat (H-3). Silakan proses di menu Pengembalian.');
    }
}
