<h1>Manajemen User</h1>

<!-- Form Tambah -->
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-2"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
        <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
        <div class="col-md-2">
            <select name="role" class="form-control" required>
                <option value="admin">Admin</option>
                <option value="ekspedisi">Ekspedisi</option>
                <option value="owner">Owner</option>
            </select>
        </div>
        <div class="col-md-6"><button type="submit" name="add" class="btn btn-primary">Tambah User</button></div>
    </div>
</form>

<table class="table">
    <thead><tr><th>ID</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach($users as $u): ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['username']; ?></td>
            <td><?php echo ucfirst($u['role']); ?></td>
            <td>
                <button class="btn btn-sm btn-warning edit-user" data-id="<?php echo $u['id']; ?>" data-username="<?php echo $u['username']; ?>" data-role="<?php echo $u['role']; ?>">Edit</button>
                <form method="post" style="display:inline;"><input type="hidden" name="id" value="<?php echo $u['id']; ?>"><button type="submit" name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button></form>
                <form method="post" style="display:inline;"><input type="hidden" name="id" value="<?php echo $u['id']; ?>"><button type="submit" name="reset" class="btn btn-sm btn-info">Reset Pass (123456)</button></form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal Edit -->
<div class="modal fade" id="editUserModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="u_id">
                    <input type="text" name="username" id="u_username" class="form-control mb-2" required>
                    <input type="password" name="password" id="u_password" class="form-control mb-2" placeholder="Kosongkan jika tidak ganti">
                    <select name="role" id="u_role" class="form-control mb-2" required>
                        <option value="admin">Admin</option>
                        <option value="ekspedisi">Ekspedisi</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div class="modal-footer"><button type="submit" name="edit" class="btn btn-primary">Update</button></div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.edit-user').forEach(btn => {
    btn.addEventListener('click', (e) => {
        document.getElementById('u_id').value = e.target.dataset.id;
        document.getElementById('u_username').value = e.target.dataset.username;
        document.getElementById('u_role').value = e.target.dataset.role;
        new bootstrap.Modal(document.getElementById('editUserModal')).show();
    });
});
</script>