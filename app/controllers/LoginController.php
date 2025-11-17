<?php
class LoginController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                logAudit($this->pdo, $user['id'], 'login', 'login');
                header('Location: ?page=dashboard');
                exit;
            } else {
                $error = "Username atau password salah";
            }
        }

        // PERBAIKAN: Gunakan header/footer khusus untuk login
        // agar tidak menampilkan sidebar navigasi utama.
        include 'app/views/templates/header_login.php';
        include 'app/views/user/login.php';
        include 'app/views/templates/footer_login.php';
    }
}
?>