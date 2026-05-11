@extends('layouts.app')

@section('title', 'Pinjam Buku')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Transaksi Peminjaman</h3>
            </div>
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Anggota</label>
                        <select name="id_anggota" class="form-control @error('id_anggota') is-invalid @enderror" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggotas as $anggota)
                                <option value="{{ $anggota->id }}" {{ old('id_anggota') == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->nis }} - {{ $anggota->nama_anggota }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_anggota')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Pilih Buku (Hanya yang tersedia)</label>
                        <select name="id_buku" class="form-control @error('id_buku') is-invalid @enderror" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($bukus as $buku)
                                <option value="{{ $buku->id }}" {{ old('id_buku') == $buku->id ? 'selected' : '' }}>
                                    {{ $buku->kode_buku }} - {{ $buku->judul_buku }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_buku')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Tanggal peminjaman otomatis diset hari ini. Tenggat kembali adalah 7 hari.</small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Proses Peminjaman</button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
