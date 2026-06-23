<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Kampus & Supplier')</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #fff;
            border-bottom: 2px solid #007bff;
            border-radius: 10px 10px 0 0 !important;
            padding: 20px;
        }
        .table th {
            background-color: #007bff;
            color: white;
            text-align: center;
            vertical-align: middle;
        }
        .table td {
            text-align: center;
            vertical-align: middle;
        }
        .btn-sm {
            margin: 2px;
        }
        .alert {
            border-radius: 10px;
        }
        .container {
            max-width: 1400px;
        }
        .pagination {
            justify-content: center;
        }
        footer {
            margin-top: 50px;
            padding: 20px;
            text-align: center;
            background-color: #fff;
            border-top: 1px solid #dee2e6;
        }
        .navbar .nav-link {
            color: rgba(255,255,255,0.9) !important;
        }
        .navbar .nav-link:hover {
            color: white !important;
        }
        .dropdown-menu {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .dropdown-item i {
            width: 20px;
            margin-right: 10px;
        }
        .badge {
            font-size: 12px;
        }
        .alert {
            animation: fadeIn 0.5s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- ============================================ -->
    <!-- NAVBAR -->
    <!-- ============================================ -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-university"></i> Sistem Kampus & Supplier
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    
                    <!-- ========================================== -->
                    <!-- MENU KAMPUS -->
                    <!-- ========================================== -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-university"></i> Kampus
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('kampus.mahasiswa.index') }}">
                                <i class="fas fa-users"></i> Mahasiswa</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('kampus.dosen.index') }}">
                                <i class="fas fa-chalkboard-user"></i> Dosen</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('kampus.matakuliah.index') }}">
                                <i class="fas fa-book"></i> Matakuliah</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('kampus.jadwal.index') }}">
                                <i class="fas fa-calendar-alt"></i> Jadwal</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('kampus.krs.index') }}">
                                <i class="fas fa-clipboard-list"></i> KRS</a>
                            </li>
                        </ul>
                    </li>

                    <!-- ========================================== -->
                    <!-- MENU SUPPLIER (TAMBAHAN BARU) -->
                    <!-- ========================================== -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-boxes"></i> Supplier
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('supplier.index') }}">
                                <i class="fas fa-truck"></i> Supplier</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('produk.index') }}">
                                <i class="fas fa-box"></i> Produk</a>
                            </li>
                        </ul>
                    </li>

                </ul>
                
                <!-- Right side navbar -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-user"></i> Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================================ -->
    <!-- MAIN CONTENT -->
    <!-- ============================================ -->
    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- ============================================ -->
    <!-- FOOTER -->
    <!-- ============================================ -->
    <footer>
        <p class="mb-0">&copy; {{ date('Y') }} Sistem Kampus & Supplier. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Auto hide alert after 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);
        });
    </script>
</body>
</html>