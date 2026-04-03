<?php
require_once '../config.php';
checkMethod('POST');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    sendError('Неверные данные');
}

$name = trim($data['name'] ?? '');
$description = trim($data['description'] ?? '');
$slug = trim($data['slug'] ?? '');
$image = trim($data['image'] ?? '');

if (empty($name)) {
    sendError('Название категории обязательно');
}
if (empty($slug)) {
    sendError('Slug категории обязателен');
}

try {
    $stmt = $pdo->prepare("INSERT INTO categories (name, description, slug, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $description, $slug, $image]);
    $id = $pdo->lastInsertId();
    sendJson(['id' => $id, 'message' => 'Категория создана'], 201);
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['sql' => $sql, 'error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}