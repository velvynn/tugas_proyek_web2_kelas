@extends('layouts.app')

@section('title', 'Tambah KRS')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Tambah KRS</h3>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kampus.krs.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Mahasiswa</label>
                <select name="npm" class="form-control @error('npm') is-invalid @enderror" required>
                    <option value="">Pilih Mahasiswa</option>
                    @foreach($mahasiswas as $mhs)
                    <option value="{{ $mhs->npm }}" {{ old('npm') == $mhs->npm ? 'selected' : '' }}>
                        {{ $mhs->npm }} - {{ $mhs->nama_mahasiswa }} ({{ $mhs->jurusan }})
                    </option>
                    @endforeach
                </select>
                @error('npm')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Matakuliah</label>
                <select name="kode_matakuliah" class="form-control @error('kode_matakuliah') is-invalid @enderror" required>
                    <option value="">Pilih Matakuliah</option>
                    @foreach($matakuliahs as $mk)
                    <option value="{{ $mk->kode_matakuliah }}" {{ old('kode_matakuliah') == $mk->kode_matakuliah ? 'selected' : '' }}>
                        {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                    </option>
                    @endforeach
                </select>
                @error('kode_matakuliah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Semester</label>
                <input type="number" name="semester" class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester') }}" min="1" max="8" required>
                @error('semester')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Tahun Akademik</label>
                <input type="text" name="tahun_akademik" class="form-control @error('tahun_akademik') is-invalid @enderror" value="{{ old('tahun_akademik') }}" placeholder="2024" required>
                @error('tahun_akademik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('kampus.krs.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection