<?php
require_once '../config.php';
header('Content-Type: application/json');

$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
$is_hit = isset($_GET['is_hit']) ? (int)$_GET['is_hit'] : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
if ($category_id) {
    $sql .= " AND category_id = ?";
    $params[] = $category_id;
}
if ($is_hit !== null) {
    $sql .= " AND is_hit = ?";
    $params[] = $is_hit;
}
$sql .= " ORDER BY id DESC";
if ($limit) {
    // Для LIMIT используем прямое подставление (без плейсхолдера)
    $sql .= " LIMIT " . (int)$limit;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($products);