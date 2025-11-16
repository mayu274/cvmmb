<?php
class LaporanController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if (!checkRole('admin') && !checkRole('owner')) {
            header('Location: ?page=dashboard');
            exit;
        }

        $type = $_GET['type'] ?? 'penjualan';
        $start_date = $_GET['start_date'] ?? date('Y-m-01');
        $end_date = $_GET['end_date'] ?? date('Y-m-t');

        if ($type == 'penjualan') {
            $stmt = $this->pdo->prepare("SELECT SUM(total) as total FROM penjualan WHERE tanggal BETWEEN ? AND ?");
            $stmt->execute([$start_date, $end_date]);
            $totalPenjualan = $stmt->fetch()['total'] ?? 0;
        } elseif ($type == 'keuangan') {
            $stmt = $this->pdo->prepare("SELECT SUM(nominal) as pemasukan FROM pemasukan WHERE tanggal BETWEEN ? AND ?");
            $stmt->execute([$start_date, $end_date]); $pemasukan = $stmt->fetch()['pemasukan'] ?? 0;

            $stmt = $this->pdo->prepare("SELECT SUM(nominal) as pengeluaran FROM pengeluaran WHERE tanggal BETWEEN ? AND ?");
            $stmt->execute([$start_date, $end_date]); $pengeluaran = $stmt->fetch()['pengeluaran'] ?? 0;

            $laba = $pemasukan - $pengeluaran;
        } elseif ($type == 'stok') {
            $stmt = $this->pdo->prepare("SELECT SUM(jumlah) as masuk FROM stok_masuk WHERE tanggal BETWEEN ? AND ?");
            $stmt->execute([$start_date, $end_date]); $masuk = $stmt->fetch()['masuk'] ?? 0;

            $stmt = $this->pdo->prepare("SELECT SUM(jumlah) as keluar FROM stok_keluar WHERE tanggal BETWEEN ? AND ?");
            $stmt->execute([$start_date, $end_date]); $keluar = $stmt->fetch()['keluar'] ?? 0;

            $akhir = $masuk - $keluar;
        }

        if (isset($_GET['export']) && $_GET['export'] == 'csv') {
            // Simple CSV export
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="laporan_' . $type . '.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Laporan ' . ucfirst($type)]);
            // Add data rows based on type
            if ($type == 'penjualan') {
                fputcsv($output, ['Total Penjualan', $totalPenjualan]);
            }
            // Similar for others
            fclose($output);
            exit;
        }

        include 'app/views/templates/header.php';
        include 'app/views/laporan/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>