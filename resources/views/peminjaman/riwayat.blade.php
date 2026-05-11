@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Peminjaman & Pengembalian</h3>
                <div class="card-tools d-flex">
                    <form action="{{ route('peminjaman.riwayat') }}" method="GET">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" name="search" class="form-control float-right" placeholder="Cari NIS/Nama/Kode Buku" value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayats as $riwayat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $riwayat->anggota->nama_anggota }}<br><small class="text-muted">{{ $riwayat->anggota->nis }}</small></td>
                            <td>{{ $riwayat->buku->judul_buku }}<br><small class="text-muted">{{ $riwayat->buku->kode_buku }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($riwayat->tanggal_pinjam)->format('d-M-Y') }}</td>
                            <td>
                                @if($riwayat->tanggal_dikembalikan)
                                    {{ \Carbon\Carbon::parse($riwayat->tanggal_dikembalikan)->format('d-M-Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($riwayat->status_peminjaman == 'selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @else
                                    <span class="badge badge-warning">Berjalan</span>
                                @endif
                            </td>
                            <td>
                                @if($riwayat->denda)
                                    <span class="text-danger">Rp {{ number_format($riwayat->denda->total_denda, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada riwayat transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
