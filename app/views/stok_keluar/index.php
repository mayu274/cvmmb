<h1>Stok Keluar</h1>

<!-- PERBAIKAN: Form hanya tampil untuk Admin -->
<?php if (checkRole('admin')): ?>
<!-- Form Input -->
<form method="post" class="mb-3 card card-body shadow-sm">
    <div class="row g-3">
        <div class="col-md-3">
            <select name="product_id" class="form-select" required>
                <option value="">Pilih Produk</option>
                <?php foreach($products as $p): ?>
                <option value="<?php echo e($p['id']); ?>">
                    <?php echo e($p['nama']); ?> (Stok: <?php echo e($p['stok']); ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo e(date('Y-m-d')); ?>"></div>
        <div class="col-md-4"><button type="submit" name="add" class="btn btn-primary w-100">Keluar</button></div>
    </div>
    <?php if (isset($error)): ?><div class="alert alert-danger mt-3"><?php echo e($error); ?></div><?php endif; ?>
</form>
<?php endif; ?>

<!-- Filter Tanggal -->
<form method="get" class="mb-3 card card-body shadow-sm">
    <div class="row g-2">
        <div class="col-md-3">
            <input type="hidden" name="page" value="stok_keluar">
            <input type="date" name="tanggal" class="form-control" value="<?php echo e($tanggal); ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Filter</button>
        </div>
    </div>
</form>

<!-- Tabel -->
<div class="card card-body shadow-sm">
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light"><tr><th>Produk</th><th>Jumlah</th><th>Tanggal</th><th>User</th></tr></thead>
    <tbody>
        <?php foreach($stokKeluar as $sk): ?>
        <tr>
            <td><?php echo e($sk['nama']); ?></td>
            <td><?php echo e($sk['jumlah']); ?></td>
            <td><?php echo e($sk['tanggal']); ?></td>
            <td><?php echo e($sk['user_id']); // TODO: Join dengan tabel users untuk dapat nama ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>