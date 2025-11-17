<h1>Stok Masuk</h1>

<!-- PERBAIKAN: Form hanya tampil untuk Admin -->
<?php if (checkRole('admin')): ?>
<!-- Form Input -->
<form method="post" class="mb-3 card card-body shadow-sm">
    <div class="row g-3">
        <div class="col-md-3">
            <select name="product_id" class="form-select" required>
                <option value="">Pilih Produk</option>
                <?php foreach($products as $p): ?>
                <option value="<?php echo e($p['id']); ?>"><?php echo e($p['nama']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required></div>
        <div class="col-md-2"><input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo e(date('Y-m-d')); ?>"></div>
        <div class="col-md-3"><button type="submit" name="add" class="btn btn-primary w-100">Tambah</button></div>
    </div>
</form>
<?php endif; ?>

<!-- Filter Tanggal -->
<form method="get" class="mb-3 card card-body shadow-sm">
    <div class="row g-2">
        <div class="col-md-3">
            <input type="hidden" name="page" value="stok_masuk">
            <input type="date" name="tanggal" class="form-control" value="<?php echo e($tanggal); ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Filter</button>
        </div>
    </div>
</form>

<!-- Tabel Riwayat -->
<div class="card card-body shadow-sm">
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light"><tr><th>Produk</th><th>Jumlah</th><th>Harga Beli</th><th>Tanggal</th><th>User</th></tr></thead>
    <tbody>
        <?php foreach($stokMasuk as $sm): ?>
        <tr>
            <td><?php echo e($sm['nama_produk']); ?></td>
            <td><?php echo e($sm['jumlah']); ?></td>
            <td>Rp <?php echo number_format($sm['harga_beli']); ?></td>
            <td><?php echo e($sm['tanggal']); ?></td>
            <td><?php echo e($sm['nama_user']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>