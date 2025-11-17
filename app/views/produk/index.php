<h1>Manajemen Produk</h1>

<!-- PERBAIKAN: Menampilkan pesan error (misal, saat gagal hapus) -->
<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo e($_SESSION['error_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<!-- PERBAIKAN: Form hanya tampil untuk Admin -->
<?php if (checkRole('admin')): ?>
<!-- Form Tambah -->
<form method="post" class="mb-3 card card-body shadow-sm">
    <div class="row g-3">
        <div class="col-md-3"><input type="text" name="nama" class="form-control" placeholder="Nama" required></div>
        <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
        <div class="col-md-2"><input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli" required></div>
        <div class="col-md-2"><input type="number" name="harga_jual" class="form-control" placeholder="Harga Jual" required></div>
        <div class="col-md-1"><input type="number" name="stok" class="form-control" placeholder="Stok" required value="0"></div>
        <div class="col-md-2"><button type="submit" name="add" class="btn btn-primary w-100">Tambah</button></div>
    </div>
</form>
<?php endif; ?>

<!-- Search & Filter -->
<div class="mb-3 card card-body shadow-sm">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" id="search" placeholder="Cari nama produk..." class="form-control">
        </div>
        <div class="col-md-3">
            <select id="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <?php foreach($categories as $cat): ?>
                <option value="<?php echo e($cat); ?>"><?php echo e($cat); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<div class="card card-body shadow-sm">
<div class="table-responsive">
<table class="table table-hover" id="productsTable">
    <!-- PERBAIKAN: Sembunyikan kolom Aksi jika bukan Admin -->
    <thead class="table-light"><tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><?php if (checkRole('admin')): ?><th>Aksi</th><?php endif; ?></tr></thead>
    <tbody>
        <?php foreach($products as $p): ?>
        <tr>
            <td><?php echo e($p['id']); ?></td>
            <td><?php echo e($p['nama']); ?></td>
            <td><?php echo e($p['kategori']); ?></td>
            <td>Rp <?php echo number_format($p['harga_beli']); ?></td>
            <td>Rp <?php echo number_format($p['harga_jual']); ?></td>
            <td><?php echo e($p['stok']); ?></td>
            
            <!-- PERBAIKAN: Tombol aksi hanya tampil untuk Admin -->
            <?php if (checkRole('admin')): ?>
            <td>
                <button class="btn btn-sm btn-warning edit-btn" 
                    data-id="<?php echo e($p['id']); ?>" 
                    data-nama="<?php echo e($p['nama']); ?>" 
                    data-kat="<?php echo e($p['kategori']); ?>" 
                    data-hb="<?php echo e($p['harga_beli']); ?>" 
                    data-hj="<?php echo e($p['harga_jual']); ?>">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo e($p['id']); ?>">
                    <button type="submit" name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk <?php echo e(addslashes($p['nama'])); ?>?')">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>

<!-- Modal Edit (Hanya untuk Admin) -->
<?php if (checkRole('admin')): ?>
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header"><h5 class="modal-title">Edit Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" id="edit_kategori" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli" id="edit_hb" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" name="harga_jual" id="edit_hj" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // JS untuk Modal dan Filter
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));

    document.getElementById('search').addEventListener('input', filterTable);
    document.getElementById('kategori').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('search').value.toLowerCase();
        const kat = document.getElementById('kategori').value.toLowerCase();
        const rows = document.querySelectorAll('#productsTable tbody tr');
        rows.forEach(row => {
            const nama = row.cells[1].textContent.toLowerCase();
            const rowKat = row.cells[2].textContent.toLowerCase();
            
            const matchSearch = nama.includes(search);
            const matchKat = (kat === '' || rowKat === kat);

            if (matchSearch && matchKat) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            let target = e.currentTarget;
            document.getElementById('edit_id').value = target.dataset.id;
            document.getElementById('edit_nama').value = target.dataset.nama;
            document.getElementById('edit_kategori').value = target.dataset.kat;
            document.getElementById('edit_hb').value = target.dataset.hb;
            document.getElementById('edit_hj').value = target.dataset.hj;
            editModal.show();
        });
    });
});
</script>
<?php else: ?>
<script>
// JS untuk Filter (Versi Read-Only)
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('search').addEventListener('input', filterTable);
    document.getElementById('kategori').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('search').value.toLowerCase();
        const kat = document.getElementById('kategori').value.toLowerCase();
        const rows = document.querySelectorAll('#productsTable tbody tr');
        rows.forEach(row => {
            const nama = row.cells[1].textContent.toLowerCase();
            const rowKat = row.cells[2].textContent.toLowerCase();
            
            const matchSearch = nama.includes(search);
            const matchKat = (kat === '' || rowKat === kat);

            if (matchSearch && matchKat) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
});
</script>
<?php endif; ?>