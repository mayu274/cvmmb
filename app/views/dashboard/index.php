<h1>Dashboard</h1>
<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Pemasukan Bulan Ini</h5>
                <p class="card-text">Rp <?php echo number_format($pemasukan); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Pengeluaran Bulan Ini</h5>
                <p class="card-text">Rp <?php echo number_format($pengeluaran); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Laba Bersih</h5>
                <p class="card-text">Rp <?php echo number_format($laba); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Produk Menipis</h5>
                <p class="card-text"><?php echo count($this->pdo->query("SELECT * FROM products WHERE stok < 10")->fetchAll()); ?></p>
            </div>
        </div>
    </div>
</div>

<canvas id="salesChart" width="400" height="100"></canvas>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?php foreach($salesData as $d) echo "'{$d['date']}',"; ?>],
        datasets: [{ label: 'Penjualan Harian', data: [<?php foreach($salesData as $d) echo "{$d['sales']},"; ?>], borderColor: 'blue' }]
    }
});
</script>

<h3>Stok Menipis</h3>
<table class="table">
    <thead><tr><th>Nama</th><th>Stok</th></tr></thead>
    <tbody>
        <?php foreach($stokMenipis as $p): ?>
        <tr><td><?php echo $p['nama']; ?></td><td><?php echo $p['stok']; ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>