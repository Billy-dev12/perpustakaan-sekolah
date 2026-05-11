@extends('layouts.app')

@section('title', 'Cetak Laporan')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h5 class="m-0">Laporan Buku</h5>
            </div>
            <div class="card-body">
                <p class="card-text">Cetak daftar seluruh koleksi buku perpustakaan.</p>
                <a href="{{ route('laporan.cetak_buku') }}" target="_blank" class="btn btn-primary"><i class="fas fa-print"></i> Cetak PDF</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h5 class="m-0">Laporan Peminjaman</h5>
            </div>
            <div class="card-body">
                <p class="card-text">Cetak daftar transaksi peminjaman buku.</p>
                <form action="{{ route('laporan.cetak_peminjaman') }}" method="GET" target="_blank">
                    <div class="form-group">
                        <label>Filter Tanggal Pinjam (Opsional)</label>
                        <div class="input-group">
                            <input type="date" name="tanggal_awal" class="form-control form-control-sm">
                            <div class="input-group-append">
                                <span class="input-group-text">s/d</span>
                            </div>
                            <input type="date" name="tanggal_akhir" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="fas fa-print"></i> Cetak PDF</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h5 class="m-0">Laporan Denda</h5>
            </div>
            <div class="card-body">
                <p class="card-text">Cetak rekapitulasi pembayaran denda keterlambatan.</p>
                <a href="{{ route('laporan.cetak_denda') }}" target="_blank" class="btn btn-danger"><i class="fas fa-print"></i> Cetak PDF</a>
            </div>
        </div>
    </div>
</div>
@endsection
