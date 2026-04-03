<?php
require_once '../config.php';
checkMethod('PUT');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['id'])) {
    sendError('Неверные данные: id товара обязателен');
}

$id = (int)$data['id'];
$category_id = isset($data['category_id']) ? (int)$data['category_id'] : null;
$name = isset($data['name']) ? trim($data['name']) : null;
$description = isset($data['description']) ? trim($data['description']) : null;
$price = isset($data['price']) ? (float)$data['price'] : null;
$old_price = isset($data['old_price']) ? (float)$data['old_price'] : null;
$image = isset($data['image']) ? trim($data['image']) : null;
$rating = isset($data['rating']) ? (float)$data['rating'] : null;
$reviews_count = isset($data['reviews_count']) ? (int)$data['reviews_count'] : null;
$is_hit = isset($data['is_hit']) ? (int)$data['is_hit'] : null;
$is_new = isset($data['is_new']) ? (int)$data['is_new'] : null;

$updates = [];
$params = [];

if ($category_id !== null) { $updates[] = "category_id = ?"; $params[] = $category_id; }
if ($name !== null) { $updates[] = "name = ?"; $params[] = $name; }
if ($description !== null) { $updates[] = "description = ?"; $params[] = $description; }
if ($price !== null) { $updates[] = "price = ?"; $params[] = $price; }
if ($old_price !== null) { $updates[] = "old_price = ?"; $params[] = $old_price; }
if ($image !== null) { $updates[] = "image = ?"; $params[] = $image; }
if ($rating !== null) { $updates[] = "rating = ?"; $params[] = $rating; }
if ($reviews_count !== null) { $updates[] = "reviews_count = ?"; $params[] = $reviews_count; }
if ($is_hit !== null) { $updates[] = "is_hit = ?"; $params[] = $is_hit; }
if ($is_new !== null) { $updates[] = "is_new = ?"; $params[] = $is_new; }

if (empty($updates)) {
    sendError('Нет данных для обновления');
}

$params[] = $id;
$sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = ?";
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    if ($stmt->rowCount() > 0) {
        sendJson(['message' => 'Товар обновлен']);
    } else {
        sendError('Товар не найден или данные не изменены', 404);
    }
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['sql' => $sql, 'error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}