<h1>Manajemen User</h1>

<!-- Form Tambah -->
<form method="post" class="mb-3 card card-body shadow-sm">
    <div class="row g-3">
        <div class="col-md-3"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
        <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
        <div class="col-md-3">
            <select name="role" class="form-select" required>
                <option value="">Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="ekspedisi">Ekspedisi</option>
                <option value="owner">Owner</option>
            </select>
        </div>
        <div class="col-md-3"><button type="submit" name="add" class="btn btn-primary w-100">Tambah User</button></div>
    </div>
</form>

<div class="card card-body shadow-sm">
<!-- PERBARUI: Menambahkan 'table-responsive' untuk mobile -->
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light"><tr><th>ID</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach($users as $u): ?>
        <tr>
            <td><?php echo e($u['id']); ?></td>
            <td><?php echo e($u['username']); ?></td>
            <td><?php echo e(ucfirst($u['role'])); ?></td>
            <td>
                <button class="btn btn-sm btn-warning edit-user" 
                    data-id="<?php echo e($u['id']); ?>" 
                    data-username="<?php echo e($u['username']); ?>" 
                    data-role="<?php echo e($u['role']); ?>">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo e($u['id']); ?>">
                    <button type="submit" name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user <?php echo e(addslashes($u['username'])); ?>?')">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo e($u['id']); ?>">
                    <button type="submit" name="reset" class="btn btn-sm btn-info" onclick="return confirm('Reset password user <?php echo e(addslashes($u['username'])); ?> menjadi 123456?')">
                        <i class="fas fa-key"></i> Reset Pass
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header"><h5 class="modal-title">Edit User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="u_id">
                    <div class="mb-3">
                        <label for="u_username" class="form-label">Username</label>
                        <input type="text" name="username" id="u_username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="u_password" class="form-label">Password</label>
                        <input type="password" name="password" id="u_password" class="form-control" placeholder="Kosongkan jika tidak ganti">
                    </div>
                    <div class="mb-3">
                        <label for="u_role" class="form-label">Role</label>
                        <select name="role" id="u_role" class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="ekspedisi">Ekspedisi</option>
                            <option value="owner">Owner</option>
                        </select>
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
    const editUserModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    document.querySelectorAll('.edit-user').forEach(btn => {
        btn.addEventListener('click', (e) => {
            let target = e.currentTarget;
            document.getElementById('u_id').value = target.dataset.id;
            document.getElementById('u_username').value = target.dataset.username;
            document.getElementById('u_role').value = target.dataset.role;
            editUserModal.show();
        });
    });
});
</script>