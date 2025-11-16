<?php
$host = 'localhost';
$dbname = 'cvmmb_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to log audit
function logAudit($pdo, $user_id, $aksi, $halaman) {
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, aksi, halaman, tanggal) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$user_id, $aksi, $halaman]);
}
?>