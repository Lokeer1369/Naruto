<?php
require_once 'config.php'; // в папке api
try {
    $stmt = $pdo->query("SELECT * FROM products WHERE is_hit = 1 LIMIT 6");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    sendJson($products);
} catch (PDOException $e) {
    logError('get_products error', ['error' => $e->getMessage()]);
    sendJson([]);
}