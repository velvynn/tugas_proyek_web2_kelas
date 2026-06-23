@extends('layouts.template')

@section('content')
    <div class="container mt-3">
        <h1>Halaman Detail Buku</h1>
        <div class="card">
            <div class="card-header">Detail Buku</div>
            <div class="card-body">
                <p><strong>Judul Buku:</strong> {{ $detailBuku->judul }}</p>
                <p><strong>Penulis:</strong> {{ $detailBuku->penulis }}</p>
                <p><strong>Tahun Terbit:</strong> {{ $detailBuku->tahun_terbit }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($detailBuku->harga, 0, ',', '.') }}</p>
                <p><strong>Kategori:</strong> {{ $detailBuku->kategori->nama_kategori ?? '-' }}</p>
                <p><strong>ISBN:</strong> {{ $detailBuku->detail->isbn ?? '-' }}</p>
                <p><strong>Jumlah Halaman:</strong> {{ $detailBuku->detail->jumlah_halaman ?? '-' }}</p>
            </div>
            <div class="card-footer">
                <a href="{{ route('buku') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection