@extends('layouts.app')

@section('title', 'Data Pengembalian')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Peminjaman Berjalan</h3>
                <div class="card-tools d-flex align-items-center">
                    <form action="{{ route('pengembalian.index') }}" method="GET" class="mr-2">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" name="search" class="form-control float-right" placeholder="Cari NIS/Nama/Kode Buku" value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                    <span class="badge badge-warning">Silakan klik "Kembalikan" untuk proses pengembalian buku</span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam (NIS)</th>
                            <th>Buku (Kode)</th>
                            <th>Tgl Pinjam</th>
                            <th>Tenggat Kembali</th>
                            <th>Status/Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $pinjam)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pinjam->anggota->nama_anggota }} ({{ $pinjam->anggota->nis }})</td>
                            <td>{{ $pinjam->buku->judul_buku }} ({{ $pinjam->buku->kode_buku }})</td>
                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d-M-Y') }}</td>
                            <td>
                                @php
                                    $tenggat = \Carbon\Carbon::parse($pinjam->tenggat_kembali);
                                    $hariIni = \Carbon\Carbon::today();
                                    $isTerlewat = $hariIni->greaterThan($tenggat);
                                    $telatHari = $isTerlewat ? $tenggat->diffInDays($hariIni) : 0;
                                @endphp
                                <span class="{{ $isTerlewat ? 'text-danger font-weight-bold' : '' }}">
                                    {{ $tenggat->format('d-M-Y') }}
                                </span>
                            </td>
                            <td>
                                @if($isTerlewat)
                                    <span class="badge badge-danger">Telat {{ $telatHari }} Hari</span>
                                    <br><small>Estimasi Denda: Rp {{ number_format($telatHari * 1000, 0, ',', '.') }}</small>
                                @else
                                    <span class="badge badge-success">Aman</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('pengembalian.store') }}" method="POST" class="d-inline" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                    @csrf
                                    <input type="hidden" name="id_peminjaman" value="{{ $pinjam->id }}">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-check"></i> Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada transaksi yang perlu dikembalikan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
