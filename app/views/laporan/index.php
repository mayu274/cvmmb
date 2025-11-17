<h1>Laporan</h1>
<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link <?php echo $type=='penjualan'?'active':''; ?>" href="?page=laporan&type=penjualan">Penjualan</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $type=='keuangan'?'active':''; ?>" href="?page=laporan&type=keuangan">Keuangan</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $type=='stok'?'active':''; ?>" href="?page=laporan&type=stok">Stok</a></li>
</ul>

<!-- Filter -->
<form method="get" class="mb-3 card card-body shadow-sm">
    <input type="hidden" name="page" value="laporan">
    <input type="hidden" name="type" value="<?php echo e($type); ?>">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="<?php echo e($start_date); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control" value="<?php echo e($end_date); ?>">
        </div>
        <div class="col-md-6">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a href="?page=laporan&type=<?php echo e($type); ?>&start_date=<?php echo e($start_date); ?>&end_date=<?php echo e($end_date); ?>&export=csv" class="btn btn-success">Export CSV</a>
            <button type="button" onclick="window.print()" class="btn btn-info">Print PDF</button>
        </div>
    </div>
</form>

<div class="card card-body shadow-sm">
<?php if ($type == 'penjualan'): ?>
    <h3>Laporan Penjualan</h3>
    <p>Periode: <?php echo e($start_date); ?> s/d <?php echo e($end_date); ?></p>
    <h4 class="text-success">Total Penjualan: Rp <?php echo number_format($totalPenjualan); ?></h4>
    <!-- Add table if needed -->
<?php elseif ($type == 'keuangan'): ?>
    <h3>Laporan Keuangan</h3>
    <p>Periode: <?php echo e($start_date); ?> s/d <?php echo e($end_date); ?></p>
    <h4 class="text-success">Pemasukan: Rp <?php echo number_format($pemasukan); ?></h4>
    <h4 class="text-danger">Pengeluaran: Rp <?php echo number_format($pengeluaran); ?></h4>
    <hr>
    <h4>Laba/Rugi: Rp <?php echo number_format($laba); ?></h4>
<?php elseif ($type == 'stok'): ?>
    <h3>Laporan Stok</h3>
    <p>Periode: <?php echo e($start_date); ?> s/d <?php echo e($end_date); ?></p>
    <h4>Stok Masuk: <?php echo number_format($masuk); ?></h4>
    <h4>Stok Keluar: <?php echo number_format($keluar); ?></h4>
    <hr>
    <h4>Perubahan Stok: <?php echo number_format($akhir); ?></h4>
<?php endif; ?>
</div>