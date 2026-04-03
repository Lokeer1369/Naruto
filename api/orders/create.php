<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Метод не разрешён', 405);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    sendError('Неверный формат данных');
}

// Валидация полей заказа
if (empty($input['full_name']) || strlen($input['full_name']) > 150) {
    sendError('Укажите корректное ФИО (не более 150 символов)');
}
if (empty($input['phone']) || !preg_match('/^\+?[0-9\s\-\(\)]{10,20}$/', $input['phone'])) {
    sendError('Некорректный номер телефона');
}
if (empty($input['address']) || strlen($input['address']) > 500) {
    sendError('Укажите корректный адрес');
}
if (empty($input['items']) || !is_array($input['items'])) {
    sendError('Корзина пуста');
}

$total_price = isset($input['total_price']) ? (float)$input['total_price'] : 0;
if ($total_price <= 0) {
    sendError('Сумма заказа должна быть положительной');
}

// Валидация каждого товара в заказе
foreach ($input['items'] as $index => $item) {
    if (empty($item['product_id']) || empty($item['quantity']) || empty($item['price'])) {
        sendError("Ошибка в позиции " . ($index+1) . ": не хватает данных");
    }
    if ($item['quantity'] <= 0 || $item['price'] <= 0) {
        sendError("Количество и цена товара должны быть положительными");
    }
    // Дополнительно можно проверить, существует ли товар с таким id
    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->execute([$item['product_id']]);
    if (!$stmt->fetch()) {
        sendError("Товар с id {$item['product_id']} не найден");
    }
}

$userId = $_SESSION['user_id'] ?? null;

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, full_name, phone, email, address, delivery_date, delivery_time, comment, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        $input['full_name'],
        $input['phone'],
        $input['email'] ?? null,
        $input['address'],
        $input['delivery_date'] ?? null,
        $input['delivery_time'] ?? null,
        $input['comment'] ?? null,
        $total_price
    ]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($input['items'] as $item) {
        $itemStmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
    }
    $pdo->commit();
    sendJson(['success' => true, 'order_id' => $orderId]);
} catch (PDOException $e) {
    $pdo->rollBack();
    logError('Order creation error', ['error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}