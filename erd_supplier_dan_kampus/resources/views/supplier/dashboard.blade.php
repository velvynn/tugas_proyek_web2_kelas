@extends('layouts.supplier')

@section('title', 'Dashboard Supplier')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <h2 class="display-4">
                    <i class="fas fa-truck text-success"></i>
                </h2>
                <h3 class="mt-3">Selamat Datang di Sistem Supplier</h3>
                <p class="text-muted">Pilih menu di atas untuk mengelola data supplier dan produk</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card bg-success text-white">
            <div class="card-body text-center py-4">
                <h1><i class="fas fa-truck"></i></h1>
                <h3>Supplier</h3>
                <p>Kelola data supplier</p>
                <a href="{{ route('supplier.supplier.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-right"></i> Kelola Supplier
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-info text-white">
            <div class="card-body text-center py-4">
                <h1><i class="fas fa-box"></i></h1>
                <h3>Produk</h3>
                <p>Kelola data produk</p>
                <a href="{{ route('supplier.produk.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-right"></i> Kelola Produk
                </a>
            </div>
        </div>
    </div>
</div>
@endsection