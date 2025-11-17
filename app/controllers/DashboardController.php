<?php
class DashboardController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        // Ringkasan Keuangan Bulanan
        $stmt = $this->pdo->prepare("SELECT SUM(nominal) as total FROM pemasukan WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())");
        $stmt->execute(); $pemasukan = $stmt->fetch()['total'] ?? 0;

        $stmt = $this->pdo->prepare("SELECT SUM(nominal) as total FROM pengeluaran WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())");
        $stmt->execute(); $pengeluaran = $stmt->fetch()['total'] ?? 0;

        $laba = $pemasukan - $pengeluaran;

        // PERUBAHAN: Menambahkan data Stok Harian
        $stmt = $this->pdo->prepare("SELECT SUM(jumlah) as total FROM stok_masuk WHERE DATE(tanggal) = CURDATE()");
        $stmt->execute();
        $stokMasukHariIni = $stmt->fetch()['total'] ?? 0;

        $stmt = $this->pdo->prepare("SELECT SUM(jumlah) as total FROM stok_keluar WHERE DATE(tanggal) = CURDATE()");
        $stmt->execute();
        $stokKeluarHariIni = $stmt->fetch()['total'] ?? 0;
        // --- Akhir Perubahan ---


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