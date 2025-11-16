<h1>Manajemen Produk</h1>

<!-- Form Tambah -->
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-3"><input type="text" name="nama" class="form-control" placeholder="Nama" required></div>
        <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
        <div class="col-md-2"><input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli" required></div>
        <div class="col-md-2"><input type="number" name="harga_jual" class="form-control" placeholder="Harga Jual" required></div>
        <div class="col-md-3"><button type="submit" name="add" class="btn btn-primary">Tambah</button></div>
    </div>
</form>

<!-- Search & Filter -->
<div class="mb-3">
    <input type="text" id="search" placeholder="Cari nama" class="form-control d-inline w-auto">
    <select id="kategori" class="form-control d-inline w-auto ms-2">
        <option value="">Semua Kategori</option>
        <?php foreach($categories as $cat): ?>
        <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
        <?php endforeach; ?>
    </select>
</div>

<table class="table" id="productsTable">
    <thead><tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach($products as $p): ?>
        <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo $p['nama']; ?></td>
            <td><?php echo $p['kategori']; ?></td>
            <td>Rp <?php echo number_format($p['harga_beli']); ?></td>
            <td>Rp <?php echo number_format($p['harga_jual']); ?></td>
            <td><?php echo $p['stok']; ?></td>
            <td>
                <button class="btn btn-sm btn-warning edit-btn" data-id="<?php echo $p['id']; ?>" data-nama="<?php echo $p['nama']; ?>" data-kat="<?php echo $p['kategori']; ?>" data-hb="<?php echo $p['harga_beli']; ?>" data-hj="<?php echo $p['harga_jual']; ?>">Edit</button>
                <?php if (checkRole('admin')): ?>
                <form method="post" style="display:inline;"><input type="hidden" name="id" value="<?php echo $p['id']; ?>"><button type="submit" name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button></form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal Edit -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="text" name="nama" id="edit_nama" class="form-control mb-2" required>
                    <input type="text" name="kategori" id="edit_kategori" class="form-control mb-2" required>
                    <input type="number" name="harga_beli" id="edit_hb" class="form-control mb-2" required>
                    <input type="number" name="harga_jual" id="edit_hj" class="form-control mb-2" required>
                </div>
                <div class="modal-footer"><button type="submit" name="edit" class="btn btn-primary">Update</button></div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('search').addEventListener('input', filterTable);
document.getElementById('kategori').addEventListener('change', filterTable);

function filterTable() {
    const search = document.getElementById('search').value.toLowerCase();
    const kat = document.getElementById('kategori').value;
    const rows = document.querySelectorAll('#productsTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowKat = row.cells[2].textContent;
        if (text.includes(search) && (kat === '' || rowKat === kat)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
        document.getElementById('edit_id').value = e.target.dataset.id;
        document.getElementById('edit_nama').value = e.target.dataset.nama;
        document.getElementById('edit_kategori').value = e.target.dataset.kat;
        document.getElementById('edit_hb').value = e.target.dataset.hb;
        document.getElementById('edit_hj').value = e.target.dataset.hj;
        new bootstrap.Modal(document.getElementById('editModal')).show();
    });
});
</script>