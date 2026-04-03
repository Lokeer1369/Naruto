<?php
require_once '../config.php';
checkMethod('PUT'); // или 'POST' если хотите

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;

if (!$id) {
    sendError('Не указан id категории');
}

$fields = [];
$params = [];

if (isset($input['name'])) {
    $fields[] = "name = ?";
    $params[] = $input['name'];
}
if (isset($input['description'])) {
    $fields[] = "description = ?";
    $params[] = $input['description'];
}
if (isset($input['slug'])) {
    $fields[] = "slug = ?";
    $params[] = $input['slug'];
}
if (isset($input['image'])) {
    $fields[] = "image = ?";
    $params[] = $input['image'];
}

if (empty($fields)) {
    sendError('Нет данных для обновления');
}

$params[] = $id;
$sql = "UPDATE categories SET " . implode(', ', $fields) . " WHERE id = ?";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    if ($stmt->rowCount() > 0) {
        sendJson(['message' => 'Категория обновлена']);
    } else {
        sendError('Категория не найдена или данные не изменены', 404);
    }
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['sql' => $sql, 'error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}