<?php
class ProdukController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if (!checkRole('admin') && !checkRole('ekspedisi')) {
            header('Location: ?page=dashboard');
            exit;
        }

        $search = $_GET['search'] ?? '';
        $kategori = $_GET['kategori'] ?? '';

        $where = "1=1";
        $params = [];
        if ($search) {
            $where .= " AND nama LIKE ?";
            $params[] = "%$search%";
        }
        if ($kategori) {
            $where .= " AND kategori = ?";
            $params[] = $kategori;
        }

        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE $where ORDER BY id DESC");
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['add'])) {
                $stmt = $this->pdo->prepare("INSERT INTO products (nama, kategori, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, 0)");
                $stmt->execute([$_POST['nama'], $_POST['kategori'], $_POST['harga_beli'], $_POST['harga_jual']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'tambah produk', 'produk');
            } elseif (isset($_POST['edit'])) {
                $stmt = $this->pdo->prepare("UPDATE products SET nama=?, kategori=?, harga_beli=?, harga_jual=? WHERE id=?");
                $stmt->execute([$_POST['nama'], $_POST['kategori'], $_POST['harga_beli'], $_POST['harga_jual'], $_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'edit produk', 'produk');
            } elseif (isset($_POST['delete']) && checkRole('admin')) {
                $stmt = $this->pdo->prepare("DELETE FROM products WHERE id=?");
                $stmt->execute([$_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'hapus produk', 'produk');
            }
            header('Location: ?page=produk');
            exit;
        }

        // Get categories for filter
        $stmt = $this->pdo->query("SELECT DISTINCT kategori FROM products");
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

        include 'app/views/templates/header.php';
        include 'app/views/produk/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>