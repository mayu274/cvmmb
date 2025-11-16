<h1>Stok Masuk</h1>

<!-- Form Input -->
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-3">
            <select name="product_id" class="form-control" required>
                <option value="">Pilih Produk</option>
                <?php foreach($products as $p): ?>
                <option value="<?php echo $p['id']; ?>"><?php echo $p['nama']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required></div>
        <div class="col-md-2"><input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div>
        <div class="col-md-3"><button type="submit" name="add" class="btn btn-primary">Tambah</button></div>
    </div>
</form>

<!-- Tabel Riwayat -->
<table class="table">
    <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga Beli</th><th>Tanggal</th><th>User</th></tr></thead>
    <tbody>
        <?php foreach($stokMasuk as $sm): ?>
        <tr>
            <td><?php echo $sm['nama']; // Assume join in query ?></td> <!-- Adjust if needed -->
            <td><?php echo $sm['jumlah']; ?></td>
            <td>Rp <?php echo number_format($sm['harga_beli']); ?></td>
            <td><?php echo $sm['tanggal']; ?></td>
            <td><?php echo $sm['user_id']; ?></td>
            <?php if (checkRole('admin')): ?>
            <td><form method="post" style="display:inline;"><input type="hidden" name="id" value="<?php echo $sm['id']; ?>"><button type="submit" name="delete" class="btn btn-sm btn-danger">Hapus</button></form></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Filter Tanggal -->
<form method="get"><input type="hidden" name="page" value="stok_masuk"><input type="date" name="tanggal" value="<?php echo $tanggal; ?>"><button type="submit" class="btn btn-secondary">Filter</button></form>