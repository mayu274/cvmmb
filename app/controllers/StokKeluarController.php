<?php
class StokKeluarController {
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

        $stmt = $this->pdo->prepare("SELECT sk.*, p.nama FROM stok_keluar sk JOIN products p ON sk.product_id = p.id WHERE DATE(tanggal) = ? ORDER BY tanggal DESC");
        $stmt->execute([$tanggal]);
        $stokKeluar = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
            $product_id = $_POST['product_id'];
            $jumlah = $_POST['jumlah'];

            // Check stok
            $stmt = $this->pdo->prepare("SELECT stok FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $stok = $stmt->fetch()['stok'];
            if ($stok < $jumlah) {
                $error = "Stok tidak cukup";
            } else {
                // Update stok
                $stmt = $this->pdo->prepare("UPDATE products SET stok = stok - ? WHERE id = ?");
                $stmt->execute([$jumlah, $product_id]);

                $stmt = $this->pdo->prepare("INSERT INTO stok_keluar (product_id, jumlah, tanggal, user_id) VALUES (?, ?, NOW(), ?)");
                $stmt->execute([$product_id, $jumlah, $_SESSION['user_id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'tambah stok keluar', 'stok_keluar');
                header('Location: ?page=stok_keluar&tanggal=' . date('Y-m-d'));
                exit;
            }
        }

        // Get products
        $stmt = $this->pdo->query("SELECT id, nama, stok FROM products WHERE stok > 0");
        $products = $stmt->fetchAll();

        include 'app/views/templates/header.php';
        include 'app/views/stok_keluar/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>