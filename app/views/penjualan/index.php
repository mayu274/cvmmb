<h1>Penjualan</h1>

<!-- PERBAIKAN: Form hanya tampil untuk Admin -->
<?php if (checkRole('admin')): ?>
<!-- Form Input -->
<form method="post" class="mb-3 card card-body shadow-sm">
    <div class="row g-3">
        <div class="col-md-3">
            <select name="product_id" class="form-select" required onchange="updatePrice(this)">
                <option value="">Pilih Produk</option>
                <?php foreach($products as $p): ?>
                <option value="<?php echo e($p['id']); ?>" data-harga="<?php echo e($p['harga_jual']); ?>">
                    <?php echo e($p['nama']); ?> (Rp <?php echo number_format($p['harga_jual']); ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="qty" id="qty" class="form-control" placeholder="Qty" required oninput="updateTotal()"></div>
        <div class="col-md-2"><input type="number" id="harga" class="form-control" placeholder="Harga" readonly></div>
        <div class="col-md-2"><input type="number" id="total" class="form-control" placeholder="Total" readonly></div>
        <div class="col-md-3"><button type="submit" name="add" class="btn btn-primary w-100">Jual</button></div>
    </div>
    <?php if (isset($error)): ?><div class="alert alert-danger mt-3"><?php echo e($error); ?></div><?php endif; ?>
</form>

<script>
function updatePrice(select) {
    let selectedOption = select.options[select.selectedIndex];
    document.getElementById('harga').value = selectedOption.dataset.harga || 0;
    updateTotal();
}
function updateTotal() {
    const qty = document.getElementById('qty').value;
    const harga = document.getElementById('harga').value;
    document.getElementById('total').value = (qty * harga) || 0;
}
</script>
<?php endif; ?>

<!-- Filter Tanggal -->
<form method="get" class="mb-3 card card-body shadow-sm">
    <div class="row g-2">
        <div class="col-md-3">
            <input type="hidden" name="page" value="penjualan">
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
    <thead class="table-light"><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Total</th><th>Tanggal</th></tr></thead>
    <tbody>
        <?php foreach($penjualan as $pj): ?>
        <tr>
            <td><?php echo e($pj['nama']); ?></td>
            <td><?php echo e($pj['qty']); ?></td>
            <td>Rp <?php echo number_format($pj['harga_jual']); ?></td>
            <td>Rp <?php echo number_format($pj['total']); ?></td>
            <td><?php echo e($pj['tanggal']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>