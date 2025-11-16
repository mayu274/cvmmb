<?php
class DashboardController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        // Ringkasan
        $stmt = $this->pdo->prepare("SELECT SUM(nominal) as total FROM pemasukan WHERE MONTH(tanggal) = MONTH(CURDATE())");
        $stmt->execute(); $pemasukan = $stmt->fetch()['total'] ?? 0;

        $stmt = $this->pdo->prepare("SELECT SUM(nominal) as total FROM pengeluaran WHERE MONTH(tanggal) = MONTH(CURDATE())");
        $stmt->execute(); $pengeluaran = $stmt->fetch()['total'] ?? 0;

        $laba = $pemasukan - $pengeluaran;

        // Stok menipis
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE stok < 10 ORDER BY stok ASC LIMIT 5");
        $stmt->execute(); $stokMenipis = $stmt->fetchAll();

        // Data grafik penjualan 30 hari
        $stmt = $this->pdo->prepare("SELECT DATE(tanggal) as date, SUM(total) as sales FROM penjualan WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY date ORDER BY date");
        $stmt->execute(); $salesData = $stmt->fetchAll();

        include 'app/views/templates/header.php';
        include 'app/views/dashboard/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>