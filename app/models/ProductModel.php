<?php
// Models can be used for complex queries, but for simplicity, queries are in controllers
class ProductModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM products");
        return $stmt->fetchAll();
    }

    // Add more methods if needed
}
?>