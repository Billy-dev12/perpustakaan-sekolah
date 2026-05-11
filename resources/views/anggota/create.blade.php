@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Anggota</h3>
            </div>
            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="nis">NIS (Nomor Induk Siswa)</label>
                        <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" id="nis" value="{{ old('nis') }}" required>
                        @error('nis')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="nama_anggota">Nama Lengkap</label>
                        <input type="text" name="nama_anggota" class="form-control @error('nama_anggota') is-invalid @enderror" id="nama_anggota" value="{{ old('nama_anggota') }}" required>
                        @error('nama_anggota')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <select name="kelas" class="form-control @error('kelas') is-invalid @enderror" id="kelas" required>
                            <option value="">-- Pilih Kelas --</option>
                            @php
                                $list_kelas = [
                                    'X PPLG', 'XI PPLG', 'XII PPLG',
                                    'X TMS', 'XI TMS', 'XII TMS'
                                ];
                            @endphp
                            @foreach($list_kelas as $kls)
                                <option value="{{ $kls }}" {{ old('kelas') == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                            @endforeach
                        </select>
                        @error('kelas')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('anggota.index') }}" class="btn btn-default">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
