<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV MMB - Sistem Pendataan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="?page=dashboard">CV MMB</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="?page=logout&logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-5 pt-3">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="?page=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <?php if (checkRole('admin') || checkRole('ekspedisi')): ?>
                        <li class="nav-item"><a class="nav-link" href="?page=produk"><i class="fas fa-box"></i> Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=stok_masuk"><i class="fas fa-arrow-down"></i> Stok Masuk</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=stok_keluar"><i class="fas fa-arrow-up"></i> Stok Keluar</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=penjualan"><i class="fas fa-shopping-cart"></i> Penjualan</a></li>
                        <?php endif; ?>
                        <?php if (checkRole('admin')): ?>
                        <li class="nav-item"><a class="nav-link" href="?page=keuangan"><i class="fas fa-money-bill"></i> Keuangan</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=user"><i class="fas fa-users"></i> User</a></li>
                        <?php endif; ?>
                        <?php if (checkRole('admin') || checkRole('owner')): ?>
                        <li class="nav-item"><a class="nav-link" href="?page=laporan"><i class="fas fa-file-alt"></i> Laporan</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">