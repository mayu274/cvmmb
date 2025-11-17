<?php

class LogoutController {
    public function handleRequest() {
        // Ambil koneksi $pdo global
        global $pdo;
        
        // Lakukan log audit SEBELUM session dihancurkan
        if (isset($_SESSION['user_id'])) {
            logAudit($pdo, $_SESSION['user_id'], 'logout', 'logout');
        }
        
        // Hancurkan session
        session_destroy();
        
        // Redirect ke halaman login
        header('Location: ?page=login');
        exit;
    }
}
?>