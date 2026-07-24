<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jastip Bumbu Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold" href="/">🌶️ Jastip Bumbu Nusantara</a>
        
        <div class="d-flex align-items-center">
            @if(session()->has('pelanggan'))
                <span class="text-white me-3 fw-bold d-none d-md-block">
                    Halo, {{ session('pelanggan')['nama'] }}!
                </span>
                
                <!-- Tombol Pesanan Saya -->
                <a href="/pesanan-saya" class="btn btn-outline-light btn-sm me-2 fw-bold">Riwayat Pesanan</a>
                
                <a href="/keranjang" class="btn btn-warning fw-bold btn-sm me-2">
                    🛒 <span class="badge bg-danger">{{ session('keranjang') ? count(session('keranjang')) : 0 }}</span>
                </a>
                
                <a href="/logout" class="btn btn-light btn-sm text-danger fw-bold">Keluar</a>
            @endif
        </div>
    </div>
</nav>
<div class="container">
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>