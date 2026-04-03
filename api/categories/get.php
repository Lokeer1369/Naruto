<?php
require_once '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : null;

if (!$id && !$slug) {
    sendError('Не указан id или slug категории');
}

try {
    $sql = "SELECT * FROM categories WHERE ";
    if ($id) {
        $sql .= "id = ?";
        $params = [$id];
    } else {
        $sql .= "slug = ?";
        $params = [$slug];
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$category) {
        sendError('Категория не найдена', 404);
    }
    sendJson($category);
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['sql' => $sql, 'error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}