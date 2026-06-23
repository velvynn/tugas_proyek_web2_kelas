@extends('layouts.app')

@section('title', 'Detail Jadwal')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-calendar-alt"></i> Detail Jadwal
        </h3>
        <a href="{{ route('kampus.jadwal.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Kode Matakuliah</th>
                <td><strong>{{ $data->kode_matakuliah }}</strong> - {{ $data->matakuliah->nama_matakuliah }}</td>
            </tr>
            <tr>
                <th>NIDN Dosen</th>
                <td><strong>{{ $data->nidn }}</strong> - {{ $data->dosen->nama_dosen }}</td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td><span class="badge bg-primary">{{ $data->kelas }}</span></td>
            </tr>
            <tr>
                <th>Hari</th>
                <td>{{ $data->hari }}</td>
            </tr>
            <tr>
                <th>Jam Mulai</th>
                <td>{{ $data->jam_mulai }}</td>
            </tr>
            <tr>
                <th>Jam Selesai</th>
                <td>{{ $data->jam_selesai }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection