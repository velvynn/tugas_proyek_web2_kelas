@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-box"></i> Detail Produk
        </h3>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Nama Produk</th>
                <td><strong>{{ $data->nama_produk }}</strong></td>
            </tr>
            <tr>
                <th>Harga</th>
                <td>Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Supplier</th>
                <td>{{ $data->supplier->nama_supplier ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat Supplier</th>
                <td>{{ $data->supplier->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <th>Dibuat Pada</th>
                <td>{{ $data->created_at->format('d-m-Y H:i:s') }}</td>
            </tr>
            <tr>
                <th>Terakhir Update</th>
                <td>{{ $data->updated_at->format('d-m-Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection