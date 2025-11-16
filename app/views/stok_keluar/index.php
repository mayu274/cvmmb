<h1>Stok Keluar</h1>

<!-- Form Input -->
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-3">
            <select name="product_id" class="form-control" required>
                <option value="">Pilih Produk</option>
                <?php foreach($products as $p): ?>
                <option value="<?php echo $p['id']; ?>"><?php echo $p['nama']; ?> (Stok: <?php echo $p['stok']; ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div>
        <div class="col-md-4"><button type="submit" name="add" class="btn btn-primary">Keluar</button></div>
    </div>
    <?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
</form>

<!-- Tabel -->
<table class="table">
    <thead><tr><th>Produk</th><th>Jumlah</th><th>Tanggal</th><th>User</th></tr></thead>
    <tbody>
        <?php foreach($stokKeluar as $sk): ?>
        <tr><td><?php echo $sk['nama']; ?></td><td><?php echo $sk['jumlah']; ?></td><td><?php echo $sk['tanggal']; ?></td><td><?php echo $sk['user_id']; ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>

<form method="get"><input type="hidden" name="page" value="stok_keluar"><input type="date" name="tanggal" value="<?php echo $tanggal; ?>"><button type="submit" class="btn btn-secondary">Filter</button></form>