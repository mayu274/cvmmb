<?php
session_start();
require_once 'app/config/database.php';

// Simple router
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Check login
if (!isset($_SESSION['user_id']) && $page != 'login') {
    header('Location: ?page=login');
    exit;
}

// Role check function
/**
 * Memeriksa apakah role pengguna saat ini sesuai dengan role yang dibutuhkan.
 * PERBAIKAN: Mengganti logika dari <= menjadi == untuk pemeriksaan yang ketat.
 * Logika <= sebelumnya menyebabkan role 'ekspedisi' (2) bisa mengakses
 * halaman 'owner' (3), yang mungkin tidak diinginkan.
 *
 * @param string $requiredRole Role yang dibutuhkan (admin, ekspedisi, owner)
 * @return bool True jika role sesuai, false jika tidak.
 */
function checkRole($requiredRole) {
    if (!isset($_SESSION['role'])) return false;
    
    // Gunakan pemeriksaan kesetaraan (==) yang ketat
    return $_SESSION['role'] == $requiredRole;
}

// Load controller based on page
$controllerFile = "app/controllers/" . ucfirst($page) . "Controller.php";
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = ucfirst($page) . "Controller";
    $controller = new $controllerClass();
    $controller->handleRequest();
} else {
    // Default to dashboard
    require_once "app/controllers/DashboardController.php";
    $controller = new DashboardController();
    $controller->handleRequest();
}
?>