<?php
// Handle logout via ?page=logout
if (isset($_GET['logout'])) {
    logAudit($this->pdo, $_SESSION['user_id'], 'logout', 'logout');
    session_destroy();
    header('Location: ?page=login');
    exit;
}
class LogoutController {
    public function handleRequest() {
        global $pdo;
        logAudit($pdo, $_SESSION['user_id'], 'logout', 'logout');
        session_destroy();
        header('Location: ?page=login');
        exit;
    }
}
?>