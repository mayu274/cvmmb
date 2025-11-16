<h1>Keuangan</h1>
<ul class="nav nav-tabs">
    <li class="nav-item"><a class="nav-link <?php echo $tab=='pemasukan'?'active':''; ?>" href="?page=keuangan&tab=pemasukan">Pemasukan</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $tab=='pengeluaran'?'active':''; ?>" href="?page=keuangan&tab=pengeluaran">Pengeluaran</a></li>
</ul>

<?php if ($tab == 'pemasukan'): ?>
<!-- Form Pemasukan -->
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-2"><input type="text" name="judul" class="form-control" placeholder="Judul" required></div>
        <div class="col-md-2"><input type="number" name="nominal" class="form-control" placeholder="Nominal" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
        <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
        <div class="col-md-2"><input type="text" name="catatan" class="form-control" placeholder="Catatan"></div>
        <div class="col-md-2"><button type="submit" name="add_pemasukan" class="btn btn-success">Tambah</button></div>
    </div>
</form>

<table class="table">
    <thead><tr><th>Judul</th><th>Nominal</th><th>Tanggal</th><th>Kategori</th><th>Catatan</th></tr></thead>
    <tbody>
        <?php foreach($pemasukan as $pm): ?>
        <tr><td><?php echo $pm['judul']; ?></td><td>Rp <?php echo number_format($pm['nominal']); ?></td><td><?php echo $pm['tanggal']; ?></td><td><?php echo $pm['kategori']; ?></td><td><?php echo $pm['catatan']; ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<!-- Similar for Pengeluaran -->
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-2"><input type="text" name="judul" class="form-control" placeholder="Judul" required></div>
        <div class="col-md-2"><input type="number" name="nominal" class="form-control" placeholder="Nominal" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
        <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
        <div class="col-md-2"><input type="text" name="catatan" class="form-control" placeholder="Catatan"></div>
        <div class="col-md-2"><button type="submit" name="add_pengeluaran" class="btn btn-danger">Tambah</button></div>
    </div>
</form>

<table class="table">
    <thead><tr><th>Judul</th><th>Nominal</th><th>Tanggal</th><th>Kategori</th><th>Catatan</th></tr></thead>
    <tbody>
        <?php foreach($pengeluaran as $pg): ?>
        <tr><td><?php echo $pg['judul']; ?></td><td>Rp <?php echo number_format($pg['nominal']); ?></td><td><?php echo $pg['tanggal']; ?></td><td><?php echo $pg['kategori']; ?></td><td><?php echo $pg['catatan']; ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>