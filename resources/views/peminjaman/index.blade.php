@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Peminjaman Aktif</h3>
                <div class="card-tools d-flex">
                    <form action="{{ route('peminjaman.index') }}" method="GET" class="mr-2">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" name="search" class="form-control float-right" placeholder="Cari NIS/Nama/Kode Buku" value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Pinjam Buku Baru
                    </a>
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
                            <th>Status</th>
                            <th>Petugas</th>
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
                                    $isTerlewat = $tenggat->isPast() && !$tenggat->isToday();
                                @endphp
                                <span class="{{ $isTerlewat ? 'text-danger font-weight-bold' : '' }}">
                                    {{ $tenggat->format('d-M-Y') }}
                                    @if($isTerlewat)
                                        (Telat)
                                    @endif
                                </span>
                            </td>
                            <td><span class="badge badge-warning">Berjalan</span></td>
                            <td>{{ $pinjam->user->username }}</td>
                            <td>
                                @if(!$isTerlewat)
                                <form action="{{ route('peminjaman.simulasi_telat', $pinjam->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Peringatan: Ini hanya untuk simulasi (Demo). Tanggal peminjaman akan dimundurkan agar statusnya menjadi telat. Lanjutkan?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-xs" title="Simulasi Telat (Demo)">
                                        <i class="fas fa-clock"></i> Buat Telat
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada transaksi peminjaman aktif.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
