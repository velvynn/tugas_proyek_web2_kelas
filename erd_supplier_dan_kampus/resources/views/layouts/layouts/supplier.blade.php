<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Supplier')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f0f8f0; }
        .navbar-supplier { background: linear-gradient(135deg, #28a745, #1e7e34); }
        .navbar-supplier .nav-link { color: rgba(255,255,255,0.9) !important; }
        .navbar-supplier .nav-link:hover { color: white !important; }
        .navbar-supplier .navbar-brand { color: white !important; font-weight: bold; }
        .card { border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border: none; }
        .card-header { background: white; border-bottom: 3px solid #28a745; border-radius: 15px 15px 0 0 !important; }
        .table th { background: #28a745; color: white; text-align: center; vertical-align: middle; }
        .table td { text-align: center; vertical-align: middle; }
        .btn-sm { margin: 2px; }
        .badge-supplier { background: #28a745; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; }
        .alert { border-radius: 10px; }
        footer { margin-top: 50px; padding: 20px; text-align: center; background: white; border-top: 1px solid #dee2e6; }
        .container { max-width: 1400px; }
    </style>
</head>
<body>
    <!-- NAVBAR SUPPLIER -->
    <nav class="navbar navbar-expand-lg navbar-supplier">
        <div class="container">
            <a class="navbar-brand" href="{{ route('supplier.dashboard') }}">
                <i class="fas fa-truck"></i> Sistem Supplier
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('supplier.supplier.index') }}">
                            <i class="fas fa-truck"></i> Supplier
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('supplier.produk.index') }}">
                            <i class="fas fa-box"></i> Produk
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer>
        <p class="mb-0">&copy; {{ date('Y') }} Sistem Supplier. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            setTimeout(function() { $('.alert').fadeOut('slow', function() { $(this).remove(); }); }, 5000);
        });
    </script>
</body>
</html>