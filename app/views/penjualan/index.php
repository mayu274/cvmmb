<h1>Penjualan</h1>

<!-- Form Input -->
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-3">
            <select name="product_id" class="form-control" required onchange="updatePrice(this)">
                <option value="">Pilih Produk</option>
                <?php foreach($products as $p): ?>
                <option value="<?php echo $p['id']; ?>" data-harga="<?php echo $p['harga_jual']; ?>"><?php echo $p['nama']; ?> (Rp <?php echo number_format($p['harga_jual']); ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="qty" id="qty" class="form-control" placeholder="Qty" required onchange="updateTotal()"></div>
        <div class="col-md-2"><input type="number" id="harga" class="form-control" placeholder="Harga" readonly></div>
        <div class="col-md-2"><input type="number" id="total" class="form-control" placeholder="Total" readonly></div>
        <div class="col-md-3"><button type="submit" name="add" class="btn btn-primary">Jual</button></div>
    </div>
    <?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
</form>

<script>
function updatePrice(select) {
    document.getElementById('harga').value = select.options[select.selectedIndex].dataset.harga;
    updateTotal();
}
function updateTotal() {
    const qty = document.getElementById('qty').value;
    const harga = document.getElementById('harga').value;
    document.getElementById('total').value = qty * harga;
}
</script>

<!-- Tabel -->
<table class="table">
    <thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Total</th><th>Tanggal</th></tr></thead>
    <tbody>
        <?php foreach($penjualan as $pj): ?>
        <tr><td><?php echo $pj['nama']; ?></td><td><?php echo $pj['qty']; ?></td><td>Rp <?php echo number_format($pj['harga_jual']); ?></td><td>Rp <?php echo number_format($pj['total']); ?></td><td><?php echo $pj['tanggal']; ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>

<form method="get"><input type="hidden" name="page" value="penjualan"><input type="date" name="tanggal" value="<?php echo $tanggal; ?>"><button type="submit" class="btn btn-secondary">Filter</button></form>