<h1>Keuangan</h1>
<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link <?php echo $tab=='pemasukan'?'active':''; ?>" href="?page=keuangan&tab=pemasukan">Pemasukan</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $tab=='pengeluaran'?'active':''; ?>" href="?page=keuangan&tab=pengeluaran">Pengeluaran</a></li>
</ul>

<?php if ($tab == 'pemasukan'): ?>
<!-- Form Pemasukan -->
<form method="post" class="mb-3 card card-body shadow-sm">
    <div class="row g-3">
        <div class="col-md-3"><input type="text" name="judul" class="form-control" placeholder="Judul" required></div>
        <div class="col-md-2"><input type="number" name="nominal" class="form-control" placeholder="Nominal" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required></div>
        <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
        <div class="col-md-2"><input type="text" name="catatan" class="form-control" placeholder="Catatan"></div>
        <div class="col-md-1"><button type="submit" name="add_pemasukan" class="btn btn-success w-100">Tambah</button></div>
    </div>
</form>

<div class="card card-body shadow-sm">
<div class="table-responsive">
<table class="table table-hover">
    <!-- PERUBAHAN: Menambah <th>Aksi</th> -->
    <thead class="table-light"><tr><th>Judul</th><th>Nominal</th><th>Tanggal</th><th>Kategori</th><th>Catatan</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach($pemasukan as $pm): ?>
        <tr>
            <td><?php echo e($pm['judul']); ?></td>
            <td>Rp <?php echo number_format($pm['nominal']); ?></td>
            <td><?php echo e($pm['tanggal']); ?></td>
            <td><?php echo e($pm['kategori']); ?></td>
            <td><?php echo e($pm['catatan']); ?></td>
            <!-- PERUBAHAN: Menambah Tombol Edit & Hapus -->
            <td>
                <button class="btn btn-sm btn-warning edit-btn" 
                    data-type="pemasukan" 
                    data-id="<?php echo e($pm['id']); ?>" 
                    data-judul="<?php echo e($pm['judul']); ?>" 
                    data-nominal="<?php echo e($pm['nominal']); ?>" 
                    data-tanggal="<?php echo e($pm['tanggal']); ?>" 
                    data-kategori="<?php echo e($pm['kategori']); ?>" 
                    data-catatan="<?php echo e($pm['catatan']); ?>">
                    <i class="fas fa-edit"></i>
                </button>
                <form method="post" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                    <input type="hidden" name="id" value="<?php echo e($pm['id']); ?>">
                    <button type="submit" name="delete_pemasukan" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>
<?php else: ?>
<!-- Similar for Pengeluaran -->
<form method="post" class="mb-3 card card-body shadow-sm">
    <div class="row g-3">
        <div class="col-md-3"><input type="text" name="judul" class="form-control" placeholder="Judul" required></div>
        <div class="col-md-2"><input type="number" name="nominal" class="form-control" placeholder="Nominal" required></div>
        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required></div>
        <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
        <div class="col-md-2"><input type="text" name="catatan" class="form-control" placeholder="Catatan"></div>
        <div class="col-md-1"><button type="submit" name="add_pengeluaran" class="btn btn-danger w-100">Tambah</button></div>
    </div>
</form>

<div class="card card-body shadow-sm">
<div class="table-responsive">
<table class="table table-hover">
    <!-- PERUBAHAN: Menambah <th>Aksi</th> -->
    <thead class="table-light"><tr><th>Judul</th><th>Nominal</th><th>Tanggal</th><th>Kategori</th><th>Catatan</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach($pengeluaran as $pg): ?>
        <tr>
            <td><?php echo e($pg['judul']); ?></td>
            <td>Rp <?php echo number_format($pg['nominal']); ?></td>
            <td><?php echo e($pg['tanggal']); ?></td>
            <td><?php echo e($pg['kategori']); ?></td>
            <td><?php echo e($pg['catatan']); ?></td>
            <!-- PERUBAHAN: Menambah Tombol Edit & Hapus -->
            <td>
                <button class="btn btn-sm btn-warning edit-btn" 
                    data-type="pengeluaran" 
                    data-id="<?php echo e($pg['id']); ?>" 
                    data-judul="<?php echo e($pg['judul']); ?>" 
                    data-nominal="<?php echo e($pg['nominal']); ?>" 
                    data-tanggal="<?php echo e($pg['tanggal']); ?>" 
                    data-kategori="<?php echo e($pg['kategori']); ?>" 
                    data-catatan="<?php echo e($pg['catatan']); ?>">
                    <i class="fas fa-edit"></i>
                </button>
                <form method="post" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                    <input type="hidden" name="id" value="<?php echo e($pg['id']); ?>">
                    <button type="submit" name="delete_pengeluaran" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>
<?php endif; ?>

<!-- PERUBAHAN: Menambahkan Modal Edit Keuangan -->
<div class="modal fade" id="editKeuanganModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalTitle">Edit Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label for="edit_judul" class="form-label">Judul</label>
                        <input type="text" name="judul" id="edit_judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nominal" class="form-label">Nominal</label>
                        <input type="number" name="nominal" id="edit_nominal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_tanggal" class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" id="edit_tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_kategori" class="form-label">Kategori</label>
                        <input type="text" name="kategori" id="edit_kategori" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_catatan" class="form-label">Catatan</label>
                        <input type="text" name="catatan" id="edit_catatan" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <!-- Tombol submit ini akan diubah namanya oleh JS -->
                    <button type="submit" id="edit_submit_btn" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editModal = new bootstrap.Modal(document.getElementById('editKeuanganModal'));
    
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            let target = e.currentTarget;
            let data = target.dataset;
            let type = data.type; // "pemasukan" or "pengeluaran"

            // Set Judul Modal
            document.getElementById('editModalTitle').innerText = (type === 'pemasukan') ? 'Edit Pemasukan' : 'Edit Pengeluaran';
            
            // Isi form
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_judul').value = data.judul;
            document.getElementById('edit_nominal').value = data.nominal;
            document.getElementById('edit_tanggal').value = data.tanggal;
            document.getElementById('edit_kategori').value = data.kategori;
            document.getElementById('edit_catatan').value = data.catatan;

            // Set nama tombol submit
            let submitBtn = document.getElementById('edit_submit_btn');
            submitBtn.name = (type === 'pemasukan') ? 'edit_pemasukan' : 'edit_pengeluaran';

            editModal.show();
        });
    });
});
</script>