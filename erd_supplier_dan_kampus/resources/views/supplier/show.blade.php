@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">
            <i class="fas fa-truck"></i> Detail Supplier
        </h3>
        <a href="{{ route('supplier.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Nama Supplier</th>
                <td><strong>{{ $data->nama_supplier }}</strong></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $data->alamat }}</td>
            </tr>
            <tr>
                <th>Jumlah Produk</th>
                <td>
                    <span class="badge bg-info">{{ $data->produks->count() }}</span> Produk
                </td>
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
        
        @if($data->produks->count() > 0)
        <h4 class="mt-4">
            <i class="fas fa-box"></i> Daftar Produk
        </h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th width="50">No</th>
                        <th>Nama Produk</th>
                        <th width="150">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data->produks as $index => $produk)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $produk->nama_produk }}</td>
                        <td class="text-center">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info mt-4">
            <i class="fas fa-info-circle"></i> Supplier ini belum memiliki produk.
        </div>
        @endif
    </div>
</div>
@endsection