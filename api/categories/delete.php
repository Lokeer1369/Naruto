<?php
require_once '../config.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не разрешён']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) && !isset($input['slug'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Не указан id или slug категории']);
    exit;
}

try {
    if (isset($input['id'])) {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$input['id']]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE slug = ?");
        $stmt->execute([$input['slug']]);
    }
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Категория удалена']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Категория не найдена']);
    }
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['sql' => $sql, 'error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}