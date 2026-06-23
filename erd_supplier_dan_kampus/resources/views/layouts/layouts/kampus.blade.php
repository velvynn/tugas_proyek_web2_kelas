<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Kampus')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f0f2f5; }
        .navbar-kampus { background: linear-gradient(135deg, #007bff, #0056b3); }
        .navbar-kampus .nav-link { color: rgba(255,255,255,0.9) !important; }
        .navbar-kampus .nav-link:hover { color: white !important; }
        .navbar-kampus .navbar-brand { color: white !important; font-weight: bold; }
        .card { border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border: none; }
        .card-header { background: white; border-bottom: 3px solid #007bff; border-radius: 15px 15px 0 0 !important; }
        .table th { background: #007bff; color: white; text-align: center; vertical-align: middle; }
        .table td { text-align: center; vertical-align: middle; }
        .btn-sm { margin: 2px; }
        .badge-kampus { background: #007bff; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; }
        .alert { border-radius: 10px; }
        footer { margin-top: 50px; padding: 20px; text-align: center; background: white; border-top: 1px solid #dee2e6; }
        .container { max-width: 1400px; }
    </style>
</head>
<body>
    <!-- NAVBAR KAMPUS -->
    <nav class="navbar navbar-expand-lg navbar-kampus">
        <div class="container">
            <a class="navbar-brand" href="{{ route('kampus.dashboard') }}">
                <i class="fas fa-university"></i> Sistem Kampus
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kampus.mahasiswa.index') }}">
                            <i class="fas fa-users"></i> Mahasiswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kampus.dosen.index') }}">
                            <i class="fas fa-chalkboard-user"></i> Dosen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kampus.matakuliah.index') }}">
                            <i class="fas fa-book"></i> Matakuliah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kampus.jadwal.index') }}">
                            <i class="fas fa-calendar-alt"></i> Jadwal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kampus.krs.index') }}">
                            <i class="fas fa-clipboard-list"></i> KRS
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
        <p class="mb-0">&copy; {{ date('Y') }} Sistem Kampus. All Rights Reserved.</p>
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