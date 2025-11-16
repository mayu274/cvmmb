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
function checkRole($requiredRole) {
    if (!isset($_SESSION['role'])) return false;
    $roles = ['admin' => 1, 'ekspedisi' => 2, 'owner' => 3];
    return $roles[$_SESSION['role']] <= $roles[$requiredRole];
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