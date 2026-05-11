@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="row">
    <div class="col-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Buku</h3>
                </div>
                <form action="{{ route('buku.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="kode_buku">Kode Buku</label>
                            <input type="text" name="kode_buku"
                                class="form-control @error('kode_buku') is-invalid @enderror" id="kode_buku"
                                value="{{ old('kode_buku') }}" required>
                            @error('kode_buku')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="judul_buku">Judul Buku</label>
                            <input type="text" name="judul_buku"
                                class="form-control @error('judul_buku') is-invalid @enderror" id="judul_buku"
                                value="{{ old('judul_buku') }}" required>
                            @error('judul_buku')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="pengarang">Pengarang</label>
                            <input type="text" name="pengarang"
                                class="form-control @error('pengarang') is-invalid @enderror" id="pengarang"
                                value="{{ old('pengarang') }}" required>
                            @error('pengarang')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="penerbit">Penerbit</label>
                            <input type="text" name="penerbit"
                                class="form-control @error('penerbit') is-invalid @enderror" id="penerbit"
                                value="{{ old('penerbit') }}" required>
                            @error('penerbit')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="tahun_terbit">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit"
                                class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit"
                                value="{{ old('tahun_terbit') }}" required>
                            @error('tahun_terbit')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                                id="stok" value="{{ old('stok', 1) }}" required>
                            @error('stok')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('buku.index') }}" class="btn btn-default">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
