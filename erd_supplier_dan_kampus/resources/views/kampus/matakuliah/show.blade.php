@extends('layouts.app')

@section('title', 'Detail Matakuliah')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-book"></i> Detail Matakuliah
        </h3>
        <a href="{{ route('kampus.matakuliah.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Kode MK</th>
                <td>{{ $data->kode_matakuliah }}</td>
            </tr>
            <tr>
                <th>Nama Matakuliah</th>
                <td>{{ $data->nama_matakuliah }}</td>
            </tr>
            <tr>
                <th>SKS</th>
                <td>{{ $data->sks }} SKS</td>
            </tr>
            <tr>
                <th>Jumlah KRS</th>
                <td>{{ $data->krs->count() }} Mahasiswa</td>
            </tr>
        </table>
        
        <ul class="nav nav-tabs mt-4">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#krs">
                    <i class="fas fa-users"></i> Daftar Mahasiswa (KRS)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#jadwal">
                    <i class="fas fa-calendar-alt"></i> Daftar Jadwal
                </a>
            </li>
        </ul>
        
        <div class="tab-content mt-3">
            <div class="tab-pane active" id="krs">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th width="50">No</th>
                                <th>NPM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Jurusan</th>
                                <th width="100">Semester</th>
                                <th width="150">Tahun Akademik</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data->krs as $index => $krs)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $krs->mahasiswa->npm }}</td>
                                <td>{{ $krs->mahasiswa->nama_mahasiswa }}</td>
                                <td>{{ $krs->mahasiswa->jurusan }}</td>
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
            <div class="tab-pane" id="jadwal">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th width="50">No</th>
                                <th>Dosen</th>
                                <th width="70">Kelas</th>
                                <th width="100">Hari</th>
                                <th width="150">Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data->jadwal as $index => $jadwal)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $jadwal->dosen->nama_dosen }}</td>
                                <td class="text-center">{{ $jadwal->kelas }}</td>
                                <td class="text-center">{{ $jadwal->hari }}</td>
                                <td class="text-center">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada jadwal</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection