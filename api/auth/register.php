<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Метод не разрешён', 405);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    sendError('Неверный формат данных');
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$phone = trim($input['phone'] ?? '');

$errors = [];

if (empty($name)) {
    $errors[] = 'Имя обязательно';
} elseif (strlen($name) > 100) {
    $errors[] = 'Имя не должно превышать 100 символов';
}

if (empty($email)) {
    $errors[] = 'Email обязателен';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Некорректный email';
}

if (empty($password)) {
    $errors[] = 'Пароль обязателен';
} elseif (strlen($password) < 6) {
    $errors[] = 'Пароль должен быть не менее 6 символов';
}

if (!empty($phone) && !preg_match('/^\+?[0-9\s\-\(\)]{10,20}$/', $phone)) {
    $errors[] = 'Некорректный номер телефона';
}

if (!empty($errors)) {
    sendError(implode(', ', $errors), 400);
}

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        sendError('Пользователь с таким email уже существует', 400);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $hash]);

    sendJson(['success' => true, 'user_id' => $pdo->lastInsertId()]);
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}
?>