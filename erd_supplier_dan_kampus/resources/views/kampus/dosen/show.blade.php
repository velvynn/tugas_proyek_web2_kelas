@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-chalkboard-user"></i> Detail Dosen
        </h3>
        <a href="{{ route('kampus.dosen.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">NIDN</th>
                <td>{{ $data->nidn }}</td>
            </tr>
            <tr>
                <th>Nama Dosen</th>
                <td>{{ $data->nama_dosen }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $data->email }}</td>
            </tr>
            <tr>
                <th>Jumlah Jadwal</th>
                <td>{{ $data->jadwal->count() }} Jadwal</td>
            </tr>
        </table>
        
        <h4 class="mt-4">Daftar Jadwal Mengajar</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th width="50">No</th>
                        <th>Kode MK</th>
                        <th>Matakuliah</th>
                        <th width="70">Kelas</th>
                        <th width="100">Hari</th>
                        <th width="150">Jam</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data->jadwal as $index => $jadwal)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $jadwal->matakuliah->kode_matakuliah }}</td>
                        <td>{{ $jadwal->matakuliah->nama_matakuliah }}</td>
                        <td class="text-center">{{ $jadwal->kelas }}</td>
                        <td class="text-center">{{ $jadwal->hari }}</td>
                        <td class="text-center">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada jadwal</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection