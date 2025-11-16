<?php
class UserController {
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

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['add'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $this->pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['username'], $password, $_POST['role']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'tambah user', 'user');
            } elseif (isset($_POST['edit'])) {
                $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
                if ($password) {
                    $stmt = $this->pdo->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
                    $stmt->execute([$_POST['username'], $password, $_POST['role'], $_POST['id']]);
                } else {
                    $stmt = $this->pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
                    $stmt->execute([$_POST['username'], $_POST['role'], $_POST['id']]);
                }
                logAudit($this->pdo, $_SESSION['user_id'], 'edit user', 'user');
            } elseif (isset($_POST['delete'])) {
                $stmt = $this->pdo->prepare("DELETE FROM users WHERE id=?");
                $stmt->execute([$_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'hapus user', 'user');
            } elseif (isset($_POST['reset'])) {
                $password = password_hash('123456', PASSWORD_DEFAULT);
                $stmt = $this->pdo->prepare("UPDATE users SET password=? WHERE id=?");
                $stmt->execute([$password, $_POST['id']]);
                logAudit($this->pdo, $_SESSION['user_id'], 'reset password user', 'user');
            }
            header('Location: ?page=user');
            exit;
        }

        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY id DESC");
        $users = $stmt->fetchAll();

        include 'app/views/templates/header.php';
        include 'app/views/user/index.php';
        include 'app/views/templates/footer.php';
    }
}
?>