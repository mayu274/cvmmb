<?php
class KeuanganController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if (!checkRole('admin')) {
            header('Location: ?page=dashboard');
            exit;
        }

        $tab = $_GET['tab'] ?? 'pemasukan';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['add_pemasukan'])) {
                $stmt = $this->pdo->prepare("INSERT INTO pemasukan (judul, nominal, tanggal, kategori, catatan, user_id) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$_POST['judul'], $_POST['nominal'], $_POST['tanggal'], $_POST['kategori'], $_POST['catatan'], $_SESSION['user_id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'tambah pemasukan', 'keuangan');
            
            } elseif (isset($_POST['add_pengeluaran'])) {
                $stmt = $this->pdo->prepare("INSERT INTO pengeluaran (judul, nominal, tanggal, kategori, catatan, user_id) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$_POST['judul'], $_POST['nominal'], $_POST['tanggal'], $_POST['kategori'], $_POST['catatan'], $_SESSION['user_id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'tambah pengeluaran', 'keuangan');
            
            // --- PERUBAHAN: Menambahkan Logika Edit/Delete ---
            
            } elseif (isset($_POST['edit_pemasukan'])) {
                $stmt = $this->pdo->prepare("UPDATE pemasukan SET judul=?, nominal=?, tanggal=?, kategori=?, catatan=? WHERE id=?");
                $stmt->execute([$_POST['judul'], $_POST['nominal'], $_POST['tanggal'], $_POST['kategori'], $_POST['catatan'], $_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'edit pemasukan', 'keuangan');
            
            } elseif (isset($_POST['delete_pemasukan'])) {
                $stmt = $this->pdo->prepare("DELETE FROM pemasukan WHERE id=?");
                $stmt->execute([$_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'hapus pemasukan', 'keuangan');
            
            } elseif (isset($_POST['edit_pengeluaran'])) {
                $stmt = $this->pdo->prepare("UPDATE pengeluaran SET judul=?, nominal=?, tanggal=?, kategori=?, catatan=? WHERE id=?");
                $stmt->execute([$_POST['judul'], $_POST['nominal'], $_POST['tanggal'], $_POST['kategori'], $_POST['catatan'], $_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'edit pengeluaran', 'keuangan');
            
            } elseif (isset($_POST['delete_pengeluaran'])) {
                $stmt = $this->pdo->prepare("DELETE FROM pengeluaran WHERE id=?");
                $stmt->execute([$_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'hapus pengeluaran', 'keuangan');
            }
            // --- Akhir Perubahan ---

            header('Location: ?page=keuangan&tab=' . $tab);
            exit;
        }

        $stmt = $this->pdo->prepare("SELECT * FROM pemasukan ORDER BY tanggal DESC");
        $stmt->execute(); $pemasukan = $stmt->fetchAll();

        $stmt = $this->pdo->prepare("SELECT * FROM pengeluaran ORDER BY tanggal DESC");
        $stmt->execute(); $pengeluaran = $stmt->fetchAll();

        include 'app/views/templates/header.php';
        include 'app/views/keuangan/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>