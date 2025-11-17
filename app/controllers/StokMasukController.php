<?php
class StokMasukController {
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

        // PERBAIKAN: Menambahkan JOIN ke tabel products untuk mendapatkan nama produk
        $stmt = $this->pdo->prepare("
            SELECT sm.*, p.nama as nama_produk, u.username as nama_user
            FROM stok_masuk sm
            JOIN products p ON sm.product_id = p.id
            JOIN users u ON sm.user_id = u.id
            WHERE DATE(sm.tanggal) = ? 
            ORDER BY sm.tanggal DESC
        ");
        $stmt->execute([$tanggal]);
        $stokMasuk = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
            $product_id = $_POST['product_id'];
            $jumlah = $_POST['jumlah'];
            $harga_beli = $_POST['harga_beli'];

            // Update stok
            $stmt = $this->pdo->prepare("UPDATE products SET stok = stok + ? WHERE id = ?");
            $stmt->execute([$jumlah, $product_id]);

            $stmt = $this->pdo->prepare("INSERT INTO stok_masuk (product_id, jumlah, harga_beli, tanggal, user_id) VALUES (?, ?, ?, NOW(), ?)");
            $stmt->execute([$product_id, $jumlah, $harga_beli, $_SESSION['user_id']]);
            logAudit($this->pdo, $_SESSION['user_id'], 'tambah stok masuk', 'stok_masuk');
            header('Location: ?page=stok_masuk&tanggal=' . date('Y-m-d'));
            exit;
        }

        // Get products for dropdown
        $stmt = $this->pdo->query("SELECT id, nama FROM products ORDER BY nama ASC");
        $products = $stmt->fetchAll();

        include 'app/views/templates/header.php';
        include 'app/views/stok_masuk/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>