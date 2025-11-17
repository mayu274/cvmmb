<!-- PERBARUI: Struktur HTML dirombak total untuk UI/UX baru -->
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #0d6efd;">CV MMB</h2>
            <p class="text-muted">Sistem Manajemen Inventaris & Penjualan</p>
        </div>

        <div class="card shadow-lg login-card">
            <div class="card-body p-5">
                <h3 class="text-center mb-4">Login</h3>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo e($error); ?></div>
                <?php endif; ?>
                
                <form method="post">
                    <!-- Menggunakan Form Floating untuk tampilan modern -->
                    <div class="form-floating mb-3">
                        <input type="text" name="username" id="username" class="form-control" placeholder="Username" required autofocus>
                        <label for="username">Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold py-2 mt-3">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>