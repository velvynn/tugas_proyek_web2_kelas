@extends('layouts.app')

@section('title', 'Detail KRS')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-clipboard-list"></i> Detail KRS
        </h3>
        <a href="{{ route('kampus.krs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">NPM Mahasiswa</th>
                <td><strong>{{ $data->npm }}</strong> - {{ $data->mahasiswa->nama_mahasiswa }}</td>
            </tr>
            <tr>
                <th>Kode Matakuliah</th>
                <td><strong>{{ $data->kode_matakuliah }}</strong> - {{ $data->matakuliah->nama_matakuliah }}</td>
            </tr>
            <tr>
                <th>Semester</th>
                <td><span class="badge bg-primary">Semester {{ $data->semester }}</span></td>
            </tr>
            <tr>
                <th>Tahun Akademik</th>
                <td>{{ $data->tahun_akademik }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection