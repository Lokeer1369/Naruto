<?php
require_once '../config.php';
checkMethod('DELETE');

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? $_GET['id'] ?? null;

if (!$id) {
    sendError('Не указан id товара');
}

try {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        sendJson(['message' => 'Товар удален']);
    } else {
        sendError('Товар не найден', 404);
    }
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['sql' => $sql, 'error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}