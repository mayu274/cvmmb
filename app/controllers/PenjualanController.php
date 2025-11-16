<?php
class PenjualanController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if (!checkRole('ekspedisi') && !checkRole('admin')) {
            header('Location: ?page=dashboard');
            exit;
        }

        $tanggal = $_GET['tanggal'] ?? date('Y-m-d');

        $stmt = $this->pdo->prepare("SELECT pj.*, p.nama FROM penjualan pj JOIN products p ON pj.product_id = p.id WHERE DATE(tanggal) = ? ORDER BY tanggal DESC");
        $stmt->execute([$tanggal]);
        $penjualan = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
            $product_id = $_POST['product_id'];
            $qty = $_POST['qty'];

            $stmt = $this->pdo->prepare("SELECT stok, harga_jual FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            if ($product['stok'] < $qty) {
                $error = "Stok tidak cukup";
            } else {
                $harga_jual = $product['harga_jual'];
                $total = $qty * $harga_jual;

                // Update stok
                $stmt = $this->pdo->prepare("UPDATE products SET stok = stok - ? WHERE id = ?");
                $stmt->execute([$qty, $product_id]);

                $stmt = $this->pdo->prepare("INSERT INTO penjualan (product_id, qty, harga_jual, total, tanggal, user_id) VALUES (?, ?, ?, ?, NOW(), ?)");
                $stmt->execute([$product_id, $qty, $harga_jual, $total, $_SESSION['user_id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'tambah penjualan', 'penjualan');
                header('Location: ?page=penjualan&tanggal=' . date('Y-m-d'));
                exit;
            }
        }

        $stmt = $this->pdo->query("SELECT id, nama, harga_jual, stok FROM products WHERE stok > 0");
        $products = $stmt->fetchAll();

        include 'app/views/templates/header.php';
        include 'app/views/penjualan/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>