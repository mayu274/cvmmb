<h1>Dashboard</h1>

<h5 class="mb-3">Ringkasan Keuangan (Bulan Ini)</h5>
<div class="row">
    <!-- Kartu Pemasukan -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-stat text-white bg-success mb-3 shadow">
            <div class="card-body">
                <div>
                    <h5 class="card-title">Pemasukan Bulan Ini</h5>
                    <p class="card-text fs-4 fw-bold">Rp <?php echo number_format($pemasukan); ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Kartu Pengeluaran -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-stat text-white bg-danger mb-3 shadow">
            <div class="card-body">
                <div>
                    <h5 class="card-title">Pengeluaran Bulan Ini</h5>
                    <p class="card-text fs-4 fw-bold">Rp <?php echo number_format($pengeluaran); ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-arrow-down-short-wide"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Kartu Laba -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-stat text-white bg-info mb-3 shadow">
            <div class="card-body">
                <div>
                    <h5 class="card-title">Laba Bersih</h5>
                    <p class="card-text fs-4 fw-bold">Rp <?php echo number_format($laba); ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<h5 class="mb-3 mt-3">Ringkasan Stok (Hari Ini)</h5>
<div class="row">
    <!-- Kartu Stok Masuk Harian (BARU) -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-stat text-white bg-primary mb-3 shadow">
            <div class="card-body">
                <div>
                    <h5 class="card-title">Stok Masuk (Hari Ini)</h5>
                    <p class="card-text fs-4 fw-bold"><?php echo number_format($stokMasukHariIni); ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Kartu Stok Keluar Harian (BARU) -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-stat text-dark bg-light mb-3 shadow">
            <div class="card-body">
                <div>
                    <h5 class="card-title">Stok Keluar (Hari Ini)</h5>
                    <p class="card-text fs-4 fw-bold"><?php echo number_format($stokKeluarHariIni); ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Kartu Stok Menipis -->
    <div class="col-lg-4 col-md-6">
        <div class="card card-stat text-white bg-warning mb-3 shadow">
            <div class="card-body">
                <div>
                    <h5 class="card-title">Produk Menipis</h5>
                    <p class="card-text fs-4 fw-bold"><?php echo e(count($stokMenipis)); ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="card card-body shadow-sm mb-3 mt-3">
    <h5>Grafik Penjualan 30 Hari Terakhir</h5>
    <!-- PERBAIKAN: Menambahkan container responsif untuk chart -->
    <div style="position: relative; height: 300px; width: 100%;">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // PERBAIKAN: Gradasi warna untuk area chart
    let gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(13, 110, 253, 0.4)');
    gradient.addColorStop(1, 'rgba(13, 110, 253, 0)');

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [<?php foreach($salesData as $d) echo "'" . e($d['date']) . "',"; ?>],
            datasets: [{ 
                label: 'Penjualan Harian', 
                data: [<?php foreach($salesData as $d) echo e($d['sales']) . ","; ?>], 
                borderColor: '#0d6efd',
                borderWidth: 2,
                // PERBAIKAN: Mengisi area di bawah garis
                fill: true,
                backgroundColor: gradient,
                // PERBAIKAN: Styling titik
                pointBackgroundColor: '#0d6efd',
                pointBorderColor: '#ffffff',
                pointHoverBackgroundColor: '#ffffff',
                pointHoverBorderColor: '#0d6efd',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.3 // Garis sedikit melengkung
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        // Format Sumbu Y sebagai Rupiah
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        // Format Tooltip (saat hover) sebagai Rupiah
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});
</script>

<div class="card card-body shadow-sm">
<h3>Stok Menipis (di bawah 10)</h3>
<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light"><tr><th>Nama</th><th>Stok</th></tr></thead>
        <tbody>
            <?php foreach($stokMenipis as $p): ?>
            <tr>
                <td><?php echo e($p['nama']); ?></td>
                <td><span class="badge bg-danger"><?php echo e($p['stok']); ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>