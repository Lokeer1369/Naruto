<?php
require_once '../config.php';
checkMethod('POST');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    sendError('Неверные данные');
}

$category_id = (int)($data['category_id'] ?? 0);
$name = trim($data['name'] ?? '');
$description = trim($data['description'] ?? '');
$price = (float)($data['price'] ?? 0);
$old_price = isset($data['old_price']) ? (float)$data['old_price'] : null;
$image = trim($data['image'] ?? '');
$is_hit = isset($data['is_hit']) ? (int)$data['is_hit'] : 0;
$is_new = isset($data['is_new']) ? (int)$data['is_new'] : 0;

if ($category_id <= 0 || empty($name) || $price <= 0) {
    sendError('Обязательные поля: category_id, name, price');
}

try {
    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, old_price, image, is_hit, is_new) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$category_id, $name, $description, $price, $old_price, $image, $is_hit, $is_new]);
    $id = $pdo->lastInsertId();
    sendJson(['id' => $id, 'message' => 'Товар создан'], 201);
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}