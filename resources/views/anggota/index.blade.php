@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Anggota (Siswa)</h3>
                <div class="card-tools">
                    <a href="{{ route('anggota.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Anggota
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Anggota</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $anggota)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $anggota->nis }}</td>
                            <td>{{ $anggota->nama_anggota }}</td>
                            <td>{{ $anggota->kelas }}</td>
                            <td>
                                <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-info btn-xs">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Data anggota kosong.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
