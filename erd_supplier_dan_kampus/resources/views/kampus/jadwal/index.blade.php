@extends('layouts.app')

@section('title', 'Data Jadwal')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-calendar-alt"></i> Data Jadwal
        </h3>
        <a href="{{ route('kampus.jadwal.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Jadwal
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
                        <th>Matakuliah</th>
                        <th>Dosen</th>
                        <th width="70">Kelas</th>
                        <th width="100">Hari</th>
                        <th width="150">Jam</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->matakuliah->kode_matakuliah }}</strong><br>
                            <small class="text-muted">{{ $item->matakuliah->nama_matakuliah }}</small>
                        </td>
                        <td>
                            <strong>{{ $item->dosen->nidn }}</strong><br>
                            <small class="text-muted">{{ $item->dosen->nama_dosen }}</small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary">{{ $item->kelas }}</span>
                        </td>
                        <td class="text-center">{{ $item->hari }}</td>
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('kampus.jadwal.show', $item->id) }}" class="btn btn-info btn-sm" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('kampus.jadwal.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('kampus.jadwal.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jadwal ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data jadwal</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection