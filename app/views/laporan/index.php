<h1>Laporan</h1>
<ul class="nav nav-tabs">
    <li class="nav-item"><a class="nav-link <?php echo $type=='penjualan'?'active':''; ?>" href="?page=laporan&type=penjualan">Penjualan</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $type=='keuangan'?'active':''; ?>" href="?page=laporan&type=keuangan">Keuangan</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $type=='stok'?'active':''; ?>" href="?page=laporan&type=stok">Stok</a></li>
</ul>

<!-- Filter -->
<form method="get" class="mb-3">
    <input type="hidden" name="page" value="laporan">
    <input type="hidden" name="type" value="<?php echo $type; ?>">
    <input type="date" name="start_date" value="<?php echo $start_date; ?>">
    <input type="date" name="end_date" value="<?php echo $end_date; ?>">
    <button type="submit" class="btn btn-secondary">Filter</button>
    <a href="?page=laporan&type=<?php echo $type; ?>&export=csv" class="btn btn-success">Export CSV</a>
    <!-- For PDF, use window.print() or simple -->
    <button onclick="window.print()" class="btn btn-info">Print PDF</button>
</form>

<?php if ($type == 'penjualan'): ?>
    <h3>Total Penjualan: Rp <?php echo number_format($totalPenjualan); ?></h3>
    <!-- Add table if needed -->
<?php elseif ($type == 'keuangan'): ?>
    <h3>Pemasukan: Rp <?php echo number_format($pemasukan); ?></h3>
    <h3>Pengeluaran: Rp <?php echo number_format($pengeluaran); ?></h3>
    <h3>Laba/Rugi: Rp <?php echo number_format($laba); ?></h3>
<?php elseif ($type == 'stok'): ?>
    <h3>Stok Masuk: <?php echo $masuk; ?></h3>
    <h3>Stok Keluar: <?php echo $keluar; ?></h3>
    <h3>Stok Akhir: <?php echo $akhir; ?></h3>
<?php endif; ?>