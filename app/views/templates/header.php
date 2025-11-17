<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV MMB - Sistem Pendataan</title>
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- PERBARUI: Memuat CSS baru dengan versi untuk cache-busting -->
    <link href="assets/css/style.css?v=2.0" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid">
            <!-- Tombol Toggler Sidebar Mobile -->
            <button class="navbar-toggler me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <a class="navbar-brand fw-bold" href="?page=dashboard">CV MMB</a>

            <div class="collapse navbar-collapse" id="navbarNavItems">
                <div class="navbar-nav ms-auto">
                    <!-- PERUBAHAN: Sapaan 'Halo' disembunyikan di mobile (d-none d-lg-block) -->
                    <span class="navbar-text me-3 d-none d-lg-block">
                        Halo, <strong><?php echo e($_SESSION['username'] ?? 'User'); ?></strong> (<?php echo e(ucfirst($_SESSION['role'] ?? 'Role')); ?>)
                    </span>
                    <!-- PERUBAHAN: Tombol Logout Asli Dihapus dari sini -->
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'dashboard') ? 'active' : ''; ?>" href="?page=dashboard"><i class="fas fa-tachometer-alt fa-fw me-2"></i> Dashboard</a></li>
                        
                        <?php if (checkRole('admin') || checkRole('ekspedisi')): ?>
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'produk') ? 'active' : ''; ?>" href="?page=produk"><i class="fas fa-box fa-fw me-2"></i> Produk</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'stok_masuk') ? 'active' : ''; ?>" href="?page=stok_masuk"><i class="fas fa-arrow-down fa-fw me-2"></i> Stok Masuk</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'stok_keluar') ? 'active' : ''; ?>" href="?page=stok_keluar"><i class="fas fa-arrow-up fa-fw me-2"></i> Stok Keluar</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'penjualan') ? 'active' : ''; ?>" href="?page=penjualan"><i class="fas fa-shopping-cart fa-fw me-2"></i> Penjualan</a></li>
                        <?php endif; ?>
                        
                        <?php if (checkRole('admin')): ?>
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'keuangan') ? 'active' : ''; ?>" href="?page=keuangan"><i class="fas fa-money-bill fa-fw me-2"></i> Keuangan</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'user') ? 'active' : ''; ?>" href="?page=user"><i class="fas fa-users fa-fw me-2"></i> User</a></li>
                        <?php endif; ?>
                        
                        <?php if (checkRole('admin') || checkRole('owner')): ?>
                        <li class="nav-item"><a class="nav-link <?php echo ($page == 'laporan') ? 'active' : ''; ?>" href="?page=laporan"><i class="fas fa-file-alt fa-fw me-2"></i> Laporan</a></li>
                        <?php endif; ?>
                    </ul>

                    <!-- PERUBAHAN: Menambahkan link Logout di bawah sidebar -->
                    <ul class="nav flex-column" style="margin-top: 20px;">
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="?page=logout" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt fa-fw me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Overlay untuk Sidebar Mobile -->
            <div class="sidebar-overlay" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"></div>

            <!-- HAPUS: style="padding-top: 56px;" (Sudah di-handle CSS) -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">