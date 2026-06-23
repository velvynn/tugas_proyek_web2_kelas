@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-user"></i> Detail Mahasiswa
        </h3>
        <a href="{{ route('kampus.mahasiswa.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">NPM</th>
                <td>{{ $data->npm }}</td>
            </tr>
            <tr>
                <th>Nama Mahasiswa</th>
                <td>{{ $data->nama_mahasiswa }}</td>
            </tr>
            <tr>
                <th>Jurusan</th>
                <td>{{ $data->jurusan }}</td>
            </tr>
            <tr>
                <th>Jumlah KRS</th>
                <td>{{ $data->krs->count() }} Mata Kuliah</td>
            </tr>
        </table>
        
        <h4 class="mt-4">Daftar KRS</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th width="50">No</th>
                        <th>Kode MK</th>
                        <th>Nama Matakuliah</th>
                        <th width="80">SKS</th>
                        <th width="100">Semester</th>
                        <th width="150">Tahun Akademik</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data->krs as $index => $krs)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $krs->matakuliah->kode_matakuliah }}</td>
                        <td>{{ $krs->matakuliah->nama_matakuliah }}</td>
                        <td class="text-center">{{ $krs->matakuliah->sks }} SKS</td>
                        <td class="text-center">Semester {{ $krs->semester }}</td>
                        <td class="text-center">{{ $krs->tahun_akademik }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada KRS</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection