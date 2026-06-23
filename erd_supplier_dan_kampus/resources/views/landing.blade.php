<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kampus & Supplier</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .card-system {
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            background: white;
            border: none;
            height: 100%;
            min-height: 300px;
        }
        .card-system:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .card-system .icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .card-system h3 {
            font-weight: bold;
            margin-bottom: 15px;
        }
        .card-system p {
            color: #666;
        }
        .btn-system {
            padding: 12px 40px;
            border-radius: 50px;
            font-weight: bold;
            margin-top: 20px;
        }
        .btn-kampus {
            background: #007bff;
            color: white;
        }
        .btn-kampus:hover {
            background: #0056b3;
            color: white;
        }
        .btn-supplier {
            background: #28a745;
            color: white;
        }
        .btn-supplier:hover {
            background: #1e7e34;
            color: white;
        }
        .container-landing {
            max-width: 900px;
        }
    </style>
</head>
<body>
    <div class="container container-landing">
        <div class="text-center mb-5">
            <h1 class="text-white display-4 fw-bold">
                <i class="fas fa-university"></i> Sistem Informasi
            </h1>
            <p class="text-white-50">Pilih sistem yang ingin Anda akses</p>
        </div>
        
        <div class="row g-4">
            <!-- Sistem Kampus -->
            <div class="col-md-6">
                <div class="card-system">
                    <div class="icon text-primary">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Sistem Kampus</h3>
                    <p>Kelola data mahasiswa, dosen, matakuliah, jadwal, dan KRS</p>
                    <a href="{{ route('kampus.dashboard') }}" class="btn btn-system btn-kampus">
                        <i class="fas fa-arrow-right"></i> Masuk Kampus
                    </a>
                </div>
            </div>
            
            <!-- Sistem Supplier -->
            <div class="col-md-6">
                <div class="card-system">
                    <div class="icon text-success">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Sistem Supplier</h3>
                    <p>Kelola data supplier dan produk</p>
                    <a href="{{ route('supplier.dashboard') }}" class="btn btn-system btn-supplier">
                        <i class="fas fa-arrow-right"></i> Masuk Supplier
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <small class="text-white-50">
                <i class="fas fa-database"></i> Database terpisah: Kampus (kampus_db) | Supplier (erd_supplier)
            </small>
        </div>
    </div>
</body>
</html>