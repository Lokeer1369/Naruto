<?php
require_once '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
if (!$id) {
    sendError('Не указан id товара');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$product) {
        sendError('Товар не найден', 404);
    }
    sendJson($product);
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['sql' => $sql, 'error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}