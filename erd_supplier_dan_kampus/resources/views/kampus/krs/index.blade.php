@extends('layouts.app')

@section('title', 'Data KRS')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-clipboard-list"></i> Data KRS
        </h3>
        <a href="{{ route('kampus.krs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah KRS
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr class="text-center">
                        <th width="50">No</th>
                        <th>Mahasiswa</th>
                        <th>Matakuliah</th>
                        <th width="100">Semester</th>
                        <th width="120">Tahun Akademik</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->mahasiswa->npm }}</strong><br>
                            <small>{{ $item->mahasiswa->nama_mahasiswa }}</small><br>
                            <span class="badge bg-secondary">{{ $item->mahasiswa->jurusan }}</span>
                        </td>
                        <td>
                            <strong>{{ $item->matakuliah->kode_matakuliah }}</strong><br>
                            <small>{{ $item->matakuliah->nama_matakuliah }}</small><br>
                            <span class="badge bg-success">{{ $item->matakuliah->sks }} SKS</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary">Semester {{ $item->semester }}</span>
                        </td>
                        <td class="text-center">{{ $item->tahun_akademik }}</td>
                        <td class="text-center">
                            <a href="{{ route('kampus.krs.show', $item->id) }}" class="btn btn-info btn-sm" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('kampus.krs.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('kampus.krs.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus KRS ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data KRS</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection